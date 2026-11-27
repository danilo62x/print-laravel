<x-layout.app :pageTitle="$pageTitle ?? null">
    @push('head')
        <script src="https://cdn.jsdelivr.net/npm/apexcharts@3.49.1/dist/apexcharts.min.js"></script>
    @endpush

    <div x-data="dashboardPage()">
        <x-app.page-header title="dashboard.title" />
        <p class="-mt-4 mb-6 text-sm text-muted" x-text="$t('dashboard.welcome', { name: $store.auth.user?.name || '' })"></p>

        {{-- KPIs --}}
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">
            <x-ui.stats-card titleKey="dashboard.kpis.orders" value="metrics.totalOrders" icon="package" accent="brand" trend="up" trendValue="9%" />
            <x-ui.stats-card titleKey="dashboard.kpis.revenue" value="$currency(metrics.revenue)" icon="dollar" accent="success" trend="up" trendValue="14%" />
            <x-ui.stats-card titleKey="dashboard.kpis.inProduction" value="metrics.inProduction" icon="printer" accent="warning" />
            <x-ui.stats-card titleKey="dashboard.kpis.leadTime" value="$t('dashboard.leadDays', { count: metrics.avgLeadDays })" icon="clock" accent="info" />
        </div>

        {{-- Charts row --}}
        <div class="mt-5 grid grid-cols-1 gap-5 xl:grid-cols-3">
            <div class="surface-card rounded-2xl border p-5 xl:col-span-2">
                <h3 class="text-base font-semibold text-heading" x-text="$t('dashboard.ordersChartTitle')"></h3>
                <div class="mt-4" x-data="ordersChart()" x-init="render()" x-ref="el"></div>
            </div>
            <div class="surface-card rounded-2xl border p-5">
                <h3 class="text-base font-semibold text-heading" x-text="$t('dashboard.categoryChartTitle')"></h3>
                <div class="mt-4" x-data="categoryChart()" x-init="render()" x-ref="el"></div>
            </div>
        </div>

        {{-- Recent orders + best sellers --}}
        <div class="mt-5 grid grid-cols-1 gap-5 xl:grid-cols-3">
            <div class="surface-card rounded-2xl border p-5 xl:col-span-2">
                <div class="flex items-center justify-between">
                    <h3 class="text-base font-semibold text-heading" x-text="$t('dashboard.recentOrders')"></h3>
                    <a href="{{ route('app.orders') }}" class="text-sm font-medium text-brand-600 hover:text-brand-700" x-text="$t('common.viewAll')"></a>
                </div>
                <div class="mt-4 overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead>
                            <tr class="border-b border-themed text-muted">
                                <th class="pb-2 pr-4 font-medium" x-text="$t('orders.code')"></th>
                                <th class="pb-2 pr-4 font-medium" x-text="$t('orders.client')"></th>
                                <th class="pb-2 pr-4 font-medium" x-text="$t('orders.stage')"></th>
                                <th class="pb-2 text-right font-medium" x-text="$t('orders.total')"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-for="o in recentOrders" :key="o.id">
                                <tr class="border-b border-themed last:border-0">
                                    <td class="py-3 pr-4 font-medium text-brand-600 dark:text-brand-400" x-text="o.code"></td>
                                    <td class="py-3 pr-4 text-muted" x-text="$store.print.clientName(o.clientId)"></td>
                                    <td class="py-3 pr-4"><x-print.stage-pill stage="o.stage" size="sm" /></td>
                                    <td class="py-3 text-right font-semibold text-heading" x-text="$currency(o.total)"></td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="surface-card rounded-2xl border p-5">
                <h3 class="text-base font-semibold text-heading" x-text="$t('dashboard.bestSellersTitle')"></h3>
                <ul class="mt-4 space-y-4">
                    <template x-for="(b, i) in bestSellers" :key="b.productId">
                        <li class="flex items-center gap-3">
                            <span class="text-sm font-bold text-muted" x-text="i + 1"></span>
                            <div class="flex-1">
                                <p class="line-clamp-1 text-sm font-medium text-heading" x-text="$store.print.productById(b.productId)?.name"></p>
                                <p class="text-xs text-muted" x-text="$t('dashboard.soldCount', { count: b.sold })"></p>
                            </div>
                            <span class="text-sm font-semibold text-brand-600 dark:text-brand-400" x-text="$compact(b.revenue)"></span>
                        </li>
                    </template>
                </ul>
            </div>
        </div>

        {{-- In production --}}
        <div class="mt-5 surface-card rounded-2xl border p-5">
            <div class="flex items-center justify-between">
                <h3 class="text-base font-semibold text-heading" x-text="$t('dashboard.inProductionTitle')"></h3>
                <a href="{{ route('app.production') }}" class="text-sm font-medium text-brand-600 hover:text-brand-700" x-text="$t('dashboard.viewBoard')"></a>
            </div>
            <template x-if="inProduction.length === 0">
                <p class="mt-6 text-center text-sm text-muted" x-text="$t('dashboard.noInProduction')"></p>
            </template>
            <div class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-3" x-show="inProduction.length > 0">
                <template x-for="o in inProduction" :key="o.id">
                    <div class="rounded-xl border border-themed p-3">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-semibold text-brand-600 dark:text-brand-400" x-text="o.code"></span>
                            <x-print.stage-pill stage="o.stage" size="sm" />
                        </div>
                        <p class="mt-1.5 line-clamp-1 text-sm font-medium text-heading" x-text="o.items[0]?.name"></p>
                        <div class="mt-1 flex items-center justify-between text-xs text-muted">
                            <span x-text="$store.print.clientName(o.clientId)"></span>
                            <span class="inline-flex items-center gap-1"><x-icon name="calendar" :size="12" /> <span x-text="$date(o.deadline)"></span></span>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function dashboardPage() {
                return {
                    bestSellers: window.prHelpers.bestSellers(),
                    get metrics() { return window.prHelpers.computeMetrics($store.print.orders); },
                    get recentOrders() {
                        return [...$store.print.orders].sort((a, b) => +new Date(b.createdAt) - +new Date(a.createdAt)).slice(0, 6);
                    },
                    get inProduction() {
                        const active = window.prHelpers.activeStages();
                        return $store.print.orders.filter(o => active.includes(o.stage)).slice(0, 6);
                    },
                };
            }

            function chartBase() {
                const dark = Alpine.store('ui').darkMode;
                const fg = dark ? '#98a2b3' : '#667085';
                const grid = dark ? '#1f2937' : '#e4e7ec';
                return {
                    chart: { fontFamily: 'Outfit, sans-serif', foreColor: fg, toolbar: { show: false }, zoom: { enabled: false } },
                    grid: { borderColor: grid, strokeDashArray: 4 },
                    tooltip: { theme: dark ? 'dark' : 'light' },
                    legend: { labels: { colors: fg } },
                    dataLabels: { enabled: false },
                    stroke: { curve: 'smooth', width: 2 },
                };
            }

            function ordersChart() {
                return {
                    chart: null,
                    render() {
                        const base = chartBase();
                        const series = window.prHelpers.ordersSeries();
                        this.chart = new ApexCharts(this.$refs.el, {
                            ...base,
                            chart: { ...base.chart, type: 'area', height: 320, stacked: false },
                            colors: ['#465fff', '#12b76a'],
                            fill: { type: 'gradient', gradient: { opacityFrom: 0.4, opacityTo: 0.05 } },
                            legend: { ...base.legend, show: true, position: 'top' },
                            xaxis: { categories: series.categories },
                            yaxis: [
                                { labels: { formatter: (v) => String(Math.round(v)) } },
                                { opposite: true, labels: { formatter: (v) => window.prHelpers.formatCompact(v) } },
                            ],
                            series: [
                                { name: $t('dashboard.ordersLegend'), data: series.orders },
                                { name: $t('dashboard.revenueLegend'), data: series.revenue },
                            ],
                        });
                        this.chart.render();
                    },
                };
            }

            function categoryChart() {
                return {
                    chart: null,
                    render() {
                        const base = chartBase();
                        const counts = window.prHelpers.ordersByCategory($store.print.orders);
                        const cats = window.prHelpers.categories().filter(c => (counts[c.id] ?? 0) > 0);
                        this.chart = new ApexCharts(this.$refs.el, {
                            ...base,
                            chart: { ...base.chart, type: 'donut', height: 320 },
                            colors: cats.map(c => c.color),
                            labels: cats.map(c => $t('categories.' + c.nameKey)),
                            legend: { ...base.legend, position: 'bottom' },
                            plotOptions: { pie: { donut: { size: '65%' } } },
                            dataLabels: { enabled: true, formatter: (v) => `${Math.round(v)}%` },
                            series: cats.map(c => counts[c.id] ?? 0),
                        });
                        this.chart.render();
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
