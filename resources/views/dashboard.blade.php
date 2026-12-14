<x-app-layout>
    <div class="epr-dashboard" id="overview">
        <div class="epr-page-heading">
            <div>
                <p class="epr-eyebrow">EXTENDED PRODUCER RESPONSIBILITY</p>
                <h1>Performance overview</h1>
                <p class="epr-subtitle">A consolidated view of material recovery and producer obligations.</p>
            </div>
            <div class="epr-report-meta">
                <span class="epr-live-mark"></span>
                <span>Illustrative sample data</span>
                <span class="epr-meta-divider"></span>
                <span>Reporting year 2026</span>
            </div>
        </div>

        <section class="epr-kpi-grid" aria-label="Annual performance indicators">
            <article class="epr-kpi">
                <div class="epr-kpi-top"><span>Placed on market</span><span class="epr-kpi-icon epr-icon-olive">POM</span></div>
                <p class="epr-kpi-value">12,480 <span>t</span></p>
                <div class="epr-kpi-foot"><span class="epr-trend-up">+8.2%</span><span>vs prior year</span></div>
            </article>
            <article class="epr-kpi">
                <div class="epr-kpi-top"><span>Collected for recovery</span><span class="epr-kpi-icon epr-icon-teal">REC</span></div>
                <p class="epr-kpi-value">9,860 <span>t</span></p>
                <div class="epr-kpi-foot"><span class="epr-trend-up">+12.4%</span><span>vs prior year</span></div>
            </article>
            <article class="epr-kpi">
                <div class="epr-kpi-top"><span>Recovery rate</span><span class="epr-kpi-icon epr-icon-amber">RATE</span></div>
                <p class="epr-kpi-value">78.9<span>%</span></p>
                <div class="epr-kpi-foot"><span class="epr-trend-up">+3.9 pp</span><span>75% target</span></div>
            </article>
            <article class="epr-kpi">
                <div class="epr-kpi-top"><span>Compliance status</span><span class="epr-kpi-icon epr-icon-coral">EPR</span></div>
                <p class="epr-kpi-value">92<span>%</span></p>
                <div class="epr-kpi-foot"><span class="epr-status-dot"></span><span>23 of 25 obligations on track</span></div>
            </article>
        </section>

        <section class="epr-analytics-grid" id="recovery" aria-label="Recovery analytics">
            <article class="epr-panel epr-trend-panel" x-data="{
                range: 12,
                selectedMonth: 'Dec',
                points: [
                    { month: 'Jan', collected: 620, target: 760 }, { month: 'Feb', collected: 690, target: 760 },
                    { month: 'Mar', collected: 650, target: 780 }, { month: 'Apr', collected: 740, target: 780 },
                    { month: 'May', collected: 720, target: 800 }, { month: 'Jun', collected: 810, target: 800 },
                    { month: 'Jul', collected: 770, target: 800 }, { month: 'Aug', collected: 860, target: 820 },
                    { month: 'Sep', collected: 820, target: 820 }, { month: 'Oct', collected: 930, target: 820 },
                    { month: 'Nov', collected: 890, target: 820 }, { month: 'Dec', collected: 1000, target: 840 }
                ],
                get visiblePoints() { return this.points.slice(-this.range); },
                get selectedPoint() { return this.visiblePoints.find(point => point.month === this.selectedMonth) || this.visiblePoints[this.visiblePoints.length - 1]; },
                x(index) { return 52 + index * (696 / Math.max(this.visiblePoints.length - 1, 1)); },
                position(index) { return this.range === 12 ? 52 + index * (696 / 11) : 52 + (index - 6) * (696 / 5); },
                y(value) { return 196 - (value / 1200) * 172; },
                linePath() { return this.visiblePoints.map((point, index) => `${index ? 'L' : 'M'}${this.x(index)} ${this.y(point.collected)}`).join(' '); },
                areaPath() { return `${this.linePath()} L ${this.x(this.visiblePoints.length - 1)} 196 L ${this.x(0)} 196 Z`; },
                targetPath() { return this.visiblePoints.map((point, index) => `${index ? 'L' : 'M'}${this.x(index)} ${this.y(point.target)}`).join(' '); },
                selectPoint(month) { this.selectedMonth = month; }
            }">
                <div class="epr-panel-heading">
                    <div>
                        <p class="epr-section-kicker">RECOVERY PERFORMANCE</p>
                        <h2>Collected material by month</h2>
                    </div>
                    <div class="epr-chart-controls" aria-label="Chart time range">
                        <button type="button" @click="range = 6; selectedMonth = 'Dec'" :aria-pressed="range === 6">6M</button>
                        <button type="button" @click="range = 12; selectedMonth = 'Dec'" :aria-pressed="range === 12">12M</button>
                    </div>
                </div>
                <div class="epr-chart-summary"><strong x-text="`${selectedPoint.collected.toLocaleString()} t`">1,000 t</strong><span><span x-text="selectedPoint.month">Dec</span> collected</span><span class="epr-chart-change" x-text="`${selectedPoint.target.toLocaleString()} t target`">840 t target</span></div>
                <div class="epr-chart-wrap">
                    <svg class="epr-trend-chart" viewBox="0 0 760 250" role="group" aria-labelledby="trend-title trend-desc" preserveAspectRatio="none">
                        <title id="trend-title">Monthly material collected compared with target</title>
                        <desc id="trend-desc">Illustrative monthly collected tonnes and recovery target for 2026. Hover over, focus, or select a month to see exact mock values.</desc>
                        <line x1="52" y1="24" x2="748" y2="24" class="chart-gridline" /><text x="5" y="28" class="chart-axis-label">1,200</text>
                        <line x1="52" y1="67" x2="748" y2="67" class="chart-gridline" /><text x="10" y="71" class="chart-axis-label">900</text>
                        <line x1="52" y1="110" x2="748" y2="110" class="chart-gridline" /><text x="10" y="114" class="chart-axis-label">600</text>
                        <line x1="52" y1="153" x2="748" y2="153" class="chart-gridline" /><text x="10" y="157" class="chart-axis-label">300</text>
                        <line x1="52" y1="196" x2="748" y2="196" class="chart-gridline" /><text x="10" y="200" class="chart-axis-label">0</text>
                        <path :d="areaPath()" class="chart-area" />
                        <path :d="targetPath()" class="chart-target-line" />
                        <path :d="linePath()" class="chart-collected-line" />
                        <line x1="52" y1="24" :x2="position(0)" y2="196" class="chart-hover-line" x-show="selectedMonth === 'Jan'" />
                        <circle :cx="position(0)" :cy="y(points[0].collected)" :r="selectedMonth === 'Jan' ? 5 : 3.5" class="chart-point" :class="selectedMonth === 'Jan' ? 'chart-point-current' : ''" tabindex="0" role="button" @mouseenter="selectPoint('Jan')" @focus="selectPoint('Jan')" @click="selectPoint('Jan')" aria-label="January: 620 tonnes collected, 760 tonne target" x-show="range === 12" /><text :x="position(0)" y="226" class="chart-axis-label chart-month" x-show="range === 12">Jan</text>
                        <line x1="52" y1="24" :x2="position(1)" y2="196" class="chart-hover-line" x-show="selectedMonth === 'Feb'" />
                        <circle :cx="position(1)" :cy="y(points[1].collected)" :r="selectedMonth === 'Feb' ? 5 : 3.5" class="chart-point" :class="selectedMonth === 'Feb' ? 'chart-point-current' : ''" tabindex="0" role="button" @mouseenter="selectPoint('Feb')" @focus="selectPoint('Feb')" @click="selectPoint('Feb')" aria-label="February: 690 tonnes collected, 760 tonne target" x-show="range === 12" /><text :x="position(1)" y="226" class="chart-axis-label chart-month" x-show="range === 12">Feb</text>
                        <line x1="52" y1="24" :x2="position(2)" y2="196" class="chart-hover-line" x-show="selectedMonth === 'Mar'" />
                        <circle :cx="position(2)" :cy="y(points[2].collected)" :r="selectedMonth === 'Mar' ? 5 : 3.5" class="chart-point" :class="selectedMonth === 'Mar' ? 'chart-point-current' : ''" tabindex="0" role="button" @mouseenter="selectPoint('Mar')" @focus="selectPoint('Mar')" @click="selectPoint('Mar')" aria-label="March: 650 tonnes collected, 780 tonne target" x-show="range === 12" /><text :x="position(2)" y="226" class="chart-axis-label chart-month" x-show="range === 12">Mar</text>
                        <line x1="52" y1="24" :x2="position(3)" y2="196" class="chart-hover-line" x-show="selectedMonth === 'Apr'" />
                        <circle :cx="position(3)" :cy="y(points[3].collected)" :r="selectedMonth === 'Apr' ? 5 : 3.5" class="chart-point" :class="selectedMonth === 'Apr' ? 'chart-point-current' : ''" tabindex="0" role="button" @mouseenter="selectPoint('Apr')" @focus="selectPoint('Apr')" @click="selectPoint('Apr')" aria-label="April: 740 tonnes collected, 780 tonne target" x-show="range === 12" /><text :x="position(3)" y="226" class="chart-axis-label chart-month" x-show="range === 12">Apr</text>
                        <line x1="52" y1="24" :x2="position(4)" y2="196" class="chart-hover-line" x-show="selectedMonth === 'May'" />
                        <circle :cx="position(4)" :cy="y(points[4].collected)" :r="selectedMonth === 'May' ? 5 : 3.5" class="chart-point" :class="selectedMonth === 'May' ? 'chart-point-current' : ''" tabindex="0" role="button" @mouseenter="selectPoint('May')" @focus="selectPoint('May')" @click="selectPoint('May')" aria-label="May: 720 tonnes collected, 800 tonne target" x-show="range === 12" /><text :x="position(4)" y="226" class="chart-axis-label chart-month" x-show="range === 12">May</text>
                        <line x1="52" y1="24" :x2="position(5)" y2="196" class="chart-hover-line" x-show="selectedMonth === 'Jun'" />
                        <circle :cx="position(5)" :cy="y(points[5].collected)" :r="selectedMonth === 'Jun' ? 5 : 3.5" class="chart-point" :class="selectedMonth === 'Jun' ? 'chart-point-current' : ''" tabindex="0" role="button" @mouseenter="selectPoint('Jun')" @focus="selectPoint('Jun')" @click="selectPoint('Jun')" aria-label="June: 810 tonnes collected, 800 tonne target" x-show="range === 12" /><text :x="position(5)" y="226" class="chart-axis-label chart-month" x-show="range === 12">Jun</text>
                        <line x1="52" y1="24" :x2="position(6)" y2="196" class="chart-hover-line" x-show="selectedMonth === 'Jul'" />
                        <circle :cx="position(6)" :cy="y(points[6].collected)" :r="selectedMonth === 'Jul' ? 5 : 3.5" class="chart-point" :class="selectedMonth === 'Jul' ? 'chart-point-current' : ''" tabindex="0" role="button" @mouseenter="selectPoint('Jul')" @focus="selectPoint('Jul')" @click="selectPoint('Jul')" aria-label="July: 770 tonnes collected, 800 tonne target" /> <text :x="position(6)" y="226" class="chart-axis-label chart-month">Jul</text>
                        <line x1="52" y1="24" :x2="position(7)" y2="196" class="chart-hover-line" x-show="selectedMonth === 'Aug'" />
                        <circle :cx="position(7)" :cy="y(points[7].collected)" :r="selectedMonth === 'Aug' ? 5 : 3.5" class="chart-point" :class="selectedMonth === 'Aug' ? 'chart-point-current' : ''" tabindex="0" role="button" @mouseenter="selectPoint('Aug')" @focus="selectPoint('Aug')" @click="selectPoint('Aug')" aria-label="August: 860 tonnes collected, 820 tonne target" /> <text :x="position(7)" y="226" class="chart-axis-label chart-month">Aug</text>
                        <line x1="52" y1="24" :x2="position(8)" y2="196" class="chart-hover-line" x-show="selectedMonth === 'Sep'" />
                        <circle :cx="position(8)" :cy="y(points[8].collected)" :r="selectedMonth === 'Sep' ? 5 : 3.5" class="chart-point" :class="selectedMonth === 'Sep' ? 'chart-point-current' : ''" tabindex="0" role="button" @mouseenter="selectPoint('Sep')" @focus="selectPoint('Sep')" @click="selectPoint('Sep')" aria-label="September: 820 tonnes collected, 820 tonne target" /> <text :x="position(8)" y="226" class="chart-axis-label chart-month">Sep</text>
                        <line x1="52" y1="24" :x2="position(9)" y2="196" class="chart-hover-line" x-show="selectedMonth === 'Oct'" />
                        <circle :cx="position(9)" :cy="y(points[9].collected)" :r="selectedMonth === 'Oct' ? 5 : 3.5" class="chart-point" :class="selectedMonth === 'Oct' ? 'chart-point-current' : ''" tabindex="0" role="button" @mouseenter="selectPoint('Oct')" @focus="selectPoint('Oct')" @click="selectPoint('Oct')" aria-label="October: 930 tonnes collected, 820 tonne target" /> <text :x="position(9)" y="226" class="chart-axis-label chart-month">Oct</text>
                        <line x1="52" y1="24" :x2="position(10)" y2="196" class="chart-hover-line" x-show="selectedMonth === 'Nov'" />
                        <circle :cx="position(10)" :cy="y(points[10].collected)" :r="selectedMonth === 'Nov' ? 5 : 3.5" class="chart-point" :class="selectedMonth === 'Nov' ? 'chart-point-current' : ''" tabindex="0" role="button" @mouseenter="selectPoint('Nov')" @focus="selectPoint('Nov')" @click="selectPoint('Nov')" aria-label="November: 890 tonnes collected, 820 tonne target" /> <text :x="position(10)" y="226" class="chart-axis-label chart-month">Nov</text>
                        <line x1="52" y1="24" :x2="position(11)" y2="196" class="chart-hover-line" x-show="selectedMonth === 'Dec'" />
                        <circle :cx="position(11)" :cy="y(points[11].collected)" :r="selectedMonth === 'Dec' ? 5 : 3.5" class="chart-point" :class="selectedMonth === 'Dec' ? 'chart-point-current' : ''" tabindex="0" role="button" @mouseenter="selectPoint('Dec')" @focus="selectPoint('Dec')" @click="selectPoint('Dec')" aria-label="December: 1,000 tonnes collected, 840 tonne target" /> <text :x="position(11)" y="226" class="chart-axis-label chart-month">Dec</text>
                    </svg>
                </div>
                <div class="epr-chart-foot"><span>Tonnes collected · sample dataset</span><span>Hover or focus a point for details</span></div>
            </article>

            <article class="epr-panel epr-material-panel">
                <div class="epr-panel-heading">
                    <div>
                        <p class="epr-section-kicker">MATERIAL MIX</p>
                        <h2>Recovery by stream</h2>
                    </div>
                    <span class="epr-period-label">2026 total</span>
                </div>
                <div class="epr-material-total">9,860 <span>tonnes</span></div>
                <div class="epr-material-list">
                    <div class="epr-material-row"><div class="epr-material-name"><span class="material-swatch swatch-paper"></span>Paper &amp; board <b>3,450 t</b></div><div class="epr-material-track"><span class="material-fill fill-paper" style="width: 35%"></span></div><span class="epr-material-percent">35%</span></div>
                    <div class="epr-material-row"><div class="epr-material-name"><span class="material-swatch swatch-plastic"></span>Plastics <b>2,760 t</b></div><div class="epr-material-track"><span class="material-fill fill-plastic" style="width: 28%"></span></div><span class="epr-material-percent">28%</span></div>
                    <div class="epr-material-row"><div class="epr-material-name"><span class="material-swatch swatch-glass"></span>Glass <b>1,775 t</b></div><div class="epr-material-track"><span class="material-fill fill-glass" style="width: 18%"></span></div><span class="epr-material-percent">18%</span></div>
                    <div class="epr-material-row"><div class="epr-material-name"><span class="material-swatch swatch-metal"></span>Metals <b>1,380 t</b></div><div class="epr-material-track"><span class="material-fill fill-metal" style="width: 14%"></span></div><span class="epr-material-percent">14%</span></div>
                    <div class="epr-material-row"><div class="epr-material-name"><span class="material-swatch swatch-other"></span>Other <b>495 t</b></div><div class="epr-material-track"><span class="material-fill fill-other" style="width: 5%"></span></div><span class="epr-material-percent">5%</span></div>
                </div>
                <p class="epr-panel-note">Share of total recovered material, by reported weight.</p>
            </article>
        </section>

        <section class="epr-lower-grid" aria-label="Compliance and collection activity">
            <article class="epr-panel epr-obligations-panel" id="obligations">
                <div class="epr-panel-heading">
                    <div>
                        <p class="epr-section-kicker">COMPLIANCE TRACKER</p>
                        <h2>Upcoming obligations</h2>
                    </div>
                    <span class="epr-count-badge">2 due soon</span>
                </div>
                <div class="epr-obligation-list">
                    <div class="epr-obligation-row"><div class="epr-obligation-date"><strong>15</strong><span>DEC</span></div><div class="epr-obligation-info"><strong>Q4 packaging return</strong><span>National registry · Packaging</span></div><span class="epr-due-status due-urgent">Due in 15 days</span></div>
                    <div class="epr-obligation-row"><div class="epr-obligation-date"><strong>31</strong><span>DEC</span></div><div class="epr-obligation-info"><strong>Annual scheme contribution</strong><span>Producer responsibility organisation</span></div><span class="epr-due-status due-upcoming">Due in 31 days</span></div>
                    <div class="epr-obligation-row"><div class="epr-obligation-date"><strong>14</strong><span>JAN</span></div><div class="epr-obligation-info"><strong>WEEE collection report</strong><span>National registry · Electricals</span></div><span class="epr-due-status due-normal">Due in 45 days</span></div>
                </div>
            </article>

            <article class="epr-panel epr-collections-panel" id="collections">
                <div class="epr-panel-heading">
                    <div>
                        <p class="epr-section-kicker">COLLECTION NETWORK</p>
                        <h2>Recent collections</h2>
                    </div>
                    <span class="epr-active-partners"><i></i> 18 active partners</span>
                </div>
                <div class="epr-table-wrap">
                    <table class="epr-collection-table">
                        <thead><tr><th>Partner / location</th><th>Material</th><th>Weight</th><th>Status</th></tr></thead>
                        <tbody>
                            <tr><td><strong>GreenLoop Recovery</strong><span>North District</span></td><td><span class="table-material"><i class="swatch-paper"></i>Paper</span></td><td>18.6 t</td><td><span class="collection-status status-verified">Verified</span></td></tr>
                            <tr><td><strong>ReCircle Services</strong><span>Central District</span></td><td><span class="table-material"><i class="swatch-plastic"></i>Plastic</span></td><td>12.2 t</td><td><span class="collection-status status-verified">Verified</span></td></tr>
                            <tr><td><strong>ClearPath Materials</strong><span>West District</span></td><td><span class="table-material"><i class="swatch-glass"></i>Glass</span></td><td>9.4 t</td><td><span class="collection-status status-review">Under review</span></td></tr>
                            <tr><td><strong>Metro Metals Co.</strong><span>South District</span></td><td><span class="table-material"><i class="swatch-metal"></i>Metal</span></td><td>6.8 t</td><td><span class="collection-status status-verified">Verified</span></td></tr>
                        </tbody>
                    </table>
                </div>
            </article>
        </section>

        <footer class="epr-dashboard-footer">Figures shown are illustrative sample values for dashboard layout purposes and are not regulatory submissions.</footer>
    </div>
</x-app-layout>
