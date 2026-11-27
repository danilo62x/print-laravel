import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';
import i18n, { LANGUAGES, formatCurrency, formatCompact, formatDate, fromNow } from './i18n.js';
import './pwa.js';

window.Alpine = Alpine;

// ─── Magics do Alpine expostos como globais ─────────────────────────────────
// As fábricas de página (dashboardPage(), ordersPage(), …) são funções
// declaradas num <script>, fora do escopo de expressão do Alpine — que é onde
// o with(scope) coloca os magics. O Alpine injeta os magics no OBJETO DE DADOS
// (injectMagics), não no window, então um `$store` ou `$t` nu dentro dessas
// funções seria ReferenceError. Espelhamos os magics em window para que elas
// continuem legíveis. Alpine.store() devolve o mesmo proxy reativo do magic,
// então os getters que leem daqui continuam reativos.
window.$store = new Proxy(
  {},
  { get: (_target, name) => (typeof name === 'string' ? Alpine.store(name) : undefined) }
);
const registerMagic = Alpine.magic.bind(Alpine);
Alpine.magic = (name, callback) => {
  registerMagic(name, callback);
  Object.defineProperty(window, `$${name}`, { configurable: true, get: () => callback() });
};

Alpine.plugin(collapse);

// ─── localStorage helpers (mirror zustand persist) ──────────────────────────
function load(key, fallback) {
  try {
    const raw = localStorage.getItem(key);
    if (!raw) return fallback;
    const parsed = JSON.parse(raw);
    // zustand persist wraps state in { state, version }
    return parsed && parsed.state ? parsed.state : parsed;
  } catch (_) {
    return fallback;
  }
}
function save(key, state) {
  try {
    localStorage.setItem(key, JSON.stringify({ state, version: 0 }));
  } catch (_) {}
}

const PR = window.PR || {};
const STAGES = () => PR.stages || [];
const ACTIVE_STAGES = () => PR.activeStages || ['arte', 'aprovacao', 'producao', 'acabamento', 'pronto'];
const CATEGORIES = () => PR.categories || [];
const QUOTE_STATUSES = () => PR.quoteStatuses || [];
const getStage = (id) => STAGES().find((s) => s.id === id) || STAGES()[0] || null;
const getCategory = (id) => CATEGORIES().find((c) => c.id === id) || CATEGORIES()[0] || null;
const getQuoteStatus = (id) => QUOTE_STATUSES().find((s) => s.id === id) || QUOTE_STATUSES()[0] || null;

function stageIndex(id) {
  return STAGES().findIndex((s) => s.id === id);
}
function nextStage(id) {
  const i = stageIndex(id);
  const stages = STAGES();
  return i >= 0 && i < stages.length - 1 ? stages[i + 1].id : null;
}

// ─── price-calculator / production-board / metrics — ported from query.ts ────
function computePrice(product, selected) {
  if (!product) return 0;
  let price = product.basePrice;
  let flatAdds = 0;
  let units = 1;
  for (const group of product.optionGroups) {
    const value = (selected && selected[group.type]) ?? group.defaultValue;
    const opt = group.options.find((o) => o.value === value) ?? group.options[0];
    if (!opt) continue;
    if (group.type === 'quantidade') {
      units = opt.qty ?? 1;
      if (opt.priceMultiplier != null) price *= opt.priceMultiplier;
    } else {
      if (opt.priceMultiplier != null) price *= opt.priceMultiplier;
      if (opt.priceAdd != null) flatAdds += opt.priceAdd;
    }
  }
  const finishingScale = Math.max(1, units / 100);
  const total = price + flatAdds * finishingScale;
  return Math.round(total * 100) / 100;
}

function defaultSelection(product) {
  const sel = {};
  for (const g of product.optionGroups) sel[g.type] = g.defaultValue;
  return sel;
}

function selectedQty(product, selected) {
  const group = product.optionGroups.find((g) => g.type === 'quantidade');
  if (!group) return 1;
  const value = (selected && selected.quantidade) ?? group.defaultValue;
  const opt = group.options.find((o) => o.value === value);
  return opt?.qty ?? 1;
}

function ordersByStage(list) {
  const out = {};
  for (const s of STAGES()) out[s.id] = [];
  for (const o of list) (out[o.stage] ??= []).push(o);
  return out;
}

function ordersForClient(list, clientId) {
  return list
    .filter((o) => o.clientId === clientId)
    .sort((a, b) => +new Date(b.createdAt) - +new Date(a.createdAt));
}

function computeMetrics(orders) {
  const active = ACTIVE_STAGES();
  const inProduction = orders.filter((o) => active.includes(o.stage)).length;
  const delivered = orders.filter((o) => o.stage === 'entregue');
  const revenue = orders.reduce((s, o) => s + o.total, 0);
  const leads = delivered.map((o) => {
    const d = (+new Date(o.deadline) - +new Date(o.createdAt)) / 86400000;
    return Math.max(0, Math.round(d));
  });
  const avgLeadDays = leads.length ? Math.round(leads.reduce((s, n) => s + n, 0) / leads.length) : 0;
  return {
    totalOrders: orders.length,
    revenue: Math.round(revenue),
    inProduction,
    delivered: delivered.length,
    avgLeadDays,
  };
}

function ordersByCategory(orders) {
  const out = {};
  for (const o of orders) {
    for (const it of o.items) out[it.category] = (out[it.category] ?? 0) + 1;
  }
  return out;
}

function ordersSeries() {
  return PR.periodSeries || { categories: [], orders: [], revenue: [] };
}

function isOverdue(order) {
  return order.stage !== 'entregue' && +new Date(order.deadline) < Date.now();
}

function daysUntil(iso) {
  return Math.ceil((+new Date(iso) - Date.now()) / 86400000);
}

function paginate(list, page, pageSize) {
  const totalPages = Math.max(1, Math.ceil(list.length / pageSize));
  const safe = Math.min(Math.max(1, page), totalPages);
  const start = (safe - 1) * pageSize;
  return { items: list.slice(start, start + pageSize), totalPages };
}

// ─── i18n magics ─────────────────────────────────────────────────────────────
Alpine.magic('t', () => (key, params) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return i18n.t(key, params);
});
Alpine.magic('currency', () => (value) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return formatCurrency(value, i18n.lang);
});
Alpine.magic('compact', () => (value) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return formatCompact(value, i18n.lang);
});
Alpine.magic('date', () => (iso) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return formatDate(iso, i18n.lang);
});
Alpine.magic('fromNow', () => (iso) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return fromNow(iso, i18n.lang);
});
Alpine.magic('tArray', () => (key) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return i18n.tArray(key);
});
Alpine.magic('lang', () => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return i18n.lang;
});

// ─── UI store — key: pr-ui (theme, sidebar, toasts, cookies) ─────────────────
let toastId = 0;
const savedUi = load('pr-ui', {});
Alpine.store('ui', {
  darkMode: savedUi.darkMode ?? false,
  sidebarCollapsed: savedUi.sidebarCollapsed ?? false,
  sidebarMobileOpen: false,
  toasts: [],
  cookiesAccepted: savedUi.cookiesAccepted ?? false,
  showCookieBanner: false,
  lang: i18n.lang,

  init() {
    this.applyTheme();
    Alpine.effect(() => {
      this.darkMode;
      this.applyTheme();
      save('pr-ui', {
        darkMode: this.darkMode,
        sidebarCollapsed: this.sidebarCollapsed,
        cookiesAccepted: this.cookiesAccepted,
      });
    });
    document.addEventListener('i18n:changed', (e) => {
      this.lang = e.detail.lang;
    });
    if (!this.cookiesAccepted) {
      setTimeout(() => this.openCookieBanner(), 800);
    }
  },
  applyTheme() {
    const root = document.documentElement;
    if (this.darkMode) root.classList.add('dark');
    else root.classList.remove('dark');
  },
  toggleDarkMode() {
    this.darkMode = !this.darkMode;
  },
  setDarkMode(v) {
    this.darkMode = v;
  },
  toggleSidebar() {
    this.sidebarCollapsed = !this.sidebarCollapsed;
  },
  toggleSidebarMobile(v) {
    this.sidebarMobileOpen = v !== undefined ? v : !this.sidebarMobileOpen;
  },
  setLang(lang) {
    i18n.setLang(lang);
    this.lang = lang;
  },
  get languages() {
    return LANGUAGES;
  },
  get currentLanguage() {
    return LANGUAGES.find((l) => l.code === this.lang) || LANGUAGES[0];
  },

  notify(message, type = 'info', duration = 4000) {
    const id = ++toastId;
    this.toasts.push({ id, message, type, duration });
    setTimeout(() => this.dismissToast(id), duration);
  },
  notifySuccess(m) {
    this.notify(m, 'success');
  },
  notifyError(m) {
    this.notify(m, 'error');
  },
  notifyWarning(m) {
    this.notify(m, 'warning');
  },
  dismissToast(id) {
    const i = this.toasts.findIndex((t) => t.id === id);
    if (i !== -1) this.toasts.splice(i, 1);
  },
  acceptCookies() {
    this.cookiesAccepted = true;
    this.showCookieBanner = false;
  },
  declineCookies() {
    this.cookiesAccepted = false;
    this.showCookieBanner = false;
  },
  openCookieBanner() {
    this.showCookieBanner = true;
  },
  closeCookieBanner() {
    this.showCookieBanner = false;
  },
});

// ─── Auth store — key: pr-auth (demo grafica@print.com / demo123) ────────────
Alpine.store('auth', {
  user: load('pr-auth', { user: null }).user ?? null,

  init() {
    if (PR.user && !this.user) {
      this.user = PR.user;
    }
    Alpine.effect(() => {
      this.user;
      save('pr-auth', { user: this.user });
    });
  },
  get isAuthenticated() {
    return this.user !== null;
  },
  setUser(user) {
    this.user = user;
  },
  logout() {
    this.user = null;
  },
  updateProfile(patch) {
    if (!this.user) return;
    this.user = { ...this.user, ...patch };
  },
});

// ─── Print data store — key: pr-print ────────────────────────────────────────
// Mirrors print/react stores/print.ts: products / orders / quotes / clients
// with the same add/update/convert/advance/attach logic and id sequence.
let seq = 9000;
const nextId = () => ++seq;
const today = () => new Date().toISOString().slice(0, 10);
const addDays = (n) => new Date(Date.now() + n * 86400000).toISOString().slice(0, 10);

const savedData = load('pr-print', {});
Alpine.store('print', {
  products: savedData.products ?? (PR.products || []),
  orders: savedData.orders ?? (PR.orders || []),
  quotes: savedData.quotes ?? (PR.quotes || []),
  clients: savedData.clients ?? (PR.clients || []),

  init() {
    Alpine.effect(() => {
      this.products.length;
      this.orders.length;
      this.quotes.length;
      this.clients.length;
      save('pr-print', {
        products: this.products,
        orders: this.orders,
        quotes: this.quotes,
        clients: this.clients,
      });
    });
  },

  productById(id) {
    return this.products.find((p) => p.id === id);
  },

  // ── Quotes ──
  addQuote({ clientId, productId, specs }) {
    const product = this.productById(productId);
    const estimate = product ? computePrice(product, specs) : 0;
    const qty = product ? selectedQty(product, specs) : 1;
    const id = nextId();
    const quote = {
      id, code: `ORC-${id}`, clientId, productId, specs, qty, estimate,
      status: 'novo', createdAt: today(),
    };
    this.quotes.unshift(quote);
    return quote;
  },
  updateQuoteStatus(id, status) {
    const q = this.quotes.find((x) => x.id === id);
    if (q) q.status = status;
  },
  convertQuoteToOrder(quoteId) {
    const quote = this.quotes.find((q) => q.id === quoteId);
    if (!quote || quote.orderId) return null;
    const product = this.productById(quote.productId);
    if (!product) return null;
    const id = nextId();
    const order = {
      id,
      code: `PED-${id}`,
      clientId: quote.clientId,
      items: [{
        productId: product.id,
        name: product.name,
        category: product.category,
        specs: quote.specs,
        qty: quote.qty,
        unitPrice: Math.round((quote.estimate / Math.max(1, quote.qty)) * 100) / 100,
      }],
      total: quote.estimate,
      stage: 'arte',
      createdAt: today(),
      deadline: addDays(product.leadDays),
      art: null,
    };
    this.orders.unshift(order);
    quote.status = 'aprovado';
    quote.orderId = id;
    return order;
  },

  // ── Orders ──
  addOrder({ clientId, items, deadlineDays, notes }) {
    const id = nextId();
    const total = items.reduce((s, it) => s + it.unitPrice * it.qty, 0);
    const lead = deadlineDays ?? Math.max(...items.map((it) => this.productById(it.productId)?.leadDays ?? 3));
    const order = {
      id, code: `PED-${id}`, clientId, items,
      total: Math.round(total * 100) / 100,
      stage: 'arte', createdAt: today(), deadline: addDays(lead), art: null, notes,
    };
    this.orders.unshift(order);
    return order;
  },
  advanceProductionStatus(id) {
    const o = this.orders.find((x) => x.id === id);
    if (!o) return;
    const next = nextStage(o.stage);
    if (next) o.stage = next;
  },
  setOrderStage(id, stage) {
    const o = this.orders.find((x) => x.id === id);
    if (o) o.stage = stage;
  },
  attachArt(id, fileName, kind, sizeKb) {
    const o = this.orders.find((x) => x.id === id);
    if (o) o.art = { name: fileName, kind, sizeKb, uploadedAt: today() };
  },
  orderById(id) {
    return this.orders.find((o) => o.id === id);
  },

  // ── Products ──
  addProduct(p) {
    const id = nextId();
    const product = { ...p, id };
    this.products.unshift(product);
    return product;
  },
  updateProduct(id, patch) {
    const p = this.products.find((x) => x.id === id);
    if (p) Object.assign(p, patch);
  },
  removeProduct(id) {
    const i = this.products.findIndex((p) => p.id === id);
    if (i !== -1) this.products.splice(i, 1);
  },

  // ── Lookups ──
  clientName(id) {
    if (id == null) return '—';
    return this.clients.find((c) => c.id === id)?.name ?? '—';
  },
});

// ─── Cart store — key: pr-cart (configured print items) ──────────────────────
function lineKey(productId, specs) {
  return [productId, specs.tamanho ?? '', specs.papel ?? '', specs.acabamento ?? '', specs.quantidade ?? ''].join('|');
}
const savedCart = load('pr-cart', { items: [] });
Alpine.store('cart', {
  items: savedCart.items ?? [],

  init() {
    Alpine.effect(() => {
      this.items.length;
      save('pr-cart', { items: this.items });
    });
  },
  add(item) {
    const id = lineKey(item.productId, item.specs);
    const idx = this.items.findIndex((i) => i.id === id);
    if (idx !== -1) {
      this.items.splice(idx, 1, { ...item, id });
    } else {
      this.items.push({ ...item, id });
    }
  },
  remove(id) {
    const i = this.items.findIndex((x) => x.id === id);
    if (i !== -1) this.items.splice(i, 1);
  },
  clear() {
    this.items = [];
  },
  get count() {
    return this.items.length;
  },
  get total() {
    return Math.round(this.items.reduce((s, i) => s + i.price, 0) * 100) / 100;
  },
});

// ─── Shared helpers exposed to Alpine x-data components ──────────────────────
window.prHelpers = {
  getStage,
  getCategory,
  getQuoteStatus,
  stageIndex,
  nextStage,
  stages: STAGES,
  activeStages: ACTIVE_STAGES,
  categories: CATEGORIES,
  quoteStatuses: QUOTE_STATUSES,
  computePrice,
  defaultSelection,
  selectedQty,
  ordersByStage,
  ordersForClient,
  computeMetrics,
  byCategory: ordersByCategory,
  ordersByCategory,
  ordersSeries,
  isOverdue,
  daysUntil,
  paginate,
  productImages: (seed, count = 4) => {
    const ids = ['1558618666-fcd25c85cd64','1561070791-2526d30994b5','1511795409834-ef04bbd61622','1560438718-eb61ede255eb','1585776245991-cf89dd7fc73a','1572044162444-ad60f128bdea','1506905925346-21bda4d32df4','1542744095-291d1f67b221','1550745165-9bc0b252726f','1598300042247-d088f8ab3a91','1611532736597-de2d4265fba3'];
    const h = (s) => { s = String(s); let v = 0; for (let k = 0; k < s.length; k++) v = (v * 31 + s.charCodeAt(k)) >>> 0; return v; };
    return Array.from({ length: count }, (_, i) => `https://images.unsplash.com/photo-${ids[h(`pr-${seed}-${i}`) % ids.length]}?w=800&h=600&fit=crop&q=70&auto=format`);
  },
  bestSellers: () => PR.bestSellers || [],
  formatCurrency: (v) => formatCurrency(v, i18n.lang),
  formatCompact: (v) => formatCompact(v, i18n.lang),
  formatDate: (iso) => formatDate(iso, i18n.lang),
  fromNow: (iso) => fromNow(iso, i18n.lang),
};

// Apply static DOM translations once Alpine is up (for any [data-i18n] nodes).
document.addEventListener('alpine:initialized', () => i18n.applyDom(document));

Alpine.start();
