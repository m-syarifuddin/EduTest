<template>
    <Head>
        <title>Dashboard - {{ $page.props.school.name }}</title>
    </Head>
    <div class="container-fluid dashboard-page mb-5 mt-5">
        <div class="row">
            <div v-for="card in statCards" :key="card.label" class="col-12 col-sm-6 col-xl-3 mb-4">
                <div class="card dashboard-stat-card border-0 shadow h-100">
                    <div class="card-body d-flex align-items-center">
                        <div class="dashboard-stat-icon me-3" :class="card.color">
                            <i :class="card.icon" aria-hidden="true"></i>
                        </div>
                        <div>
                            <div class="text-muted small">{{ card.label }}</div>
                            <div class="dashboard-stat-value">{{ card.value }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12 col-xl-6 mb-4">
                <section class="card dashboard-panel border-0 shadow h-100">
                    <div class="card-body">
                        <h2 class="h5 fw-bold mb-1">Statistik Ujian</h2>
                        <p class="text-muted mb-4">Jumlah pengerjaan ujian yang selesai per bulan</p>

                        <div class="chart" role="img" :aria-label="chartDescription">
                            <div class="chart-y-axis" aria-hidden="true">
                                <span>{{ chartMax }}</span>
                                <span>{{ Math.round(chartMax * 0.75) }}</span>
                                <span>{{ Math.round(chartMax * 0.5) }}</span>
                                <span>{{ Math.round(chartMax * 0.25) }}</span>
                                <span>0</span>
                            </div>
                            <div class="chart-bars">
                                <div v-for="month in monthlyActivity" :key="month.label" class="chart-month">
                                    <div class="chart-bar-area">
                                        <span v-if="month.count" class="chart-value">{{ month.count }}</span>
                                        <div
                                            class="chart-bar"
                                            :style="{ height: `${month.count ? (month.count / chartMax) * 100 : 0}%` }"
                                        ></div>
                                    </div>
                                    <span class="chart-month-label">{{ month.label }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>

            <div class="col-12 col-xl-6 mb-4">
                <section class="card dashboard-panel border-0 shadow h-100">
                    <div class="card-body">
                        <h2 class="h5 fw-bold mb-1">Ujian Terbaru</h2>
                        <p class="text-muted mb-3">Jadwal sesi ujian terbaru</p>

                        <div v-if="recentSessions.length" class="recent-session-list">
                            <Link
                                v-for="session in recentSessions"
                                :key="session.id"
                                :href="`/admin/exam_sessions/${session.id}`"
                                class="recent-session"
                            >
                                <span class="recent-session-icon"><i class="fa fa-clipboard-list" aria-hidden="true"></i></span>
                                <span class="recent-session-info">
                                    <strong>{{ session.title }}</strong>
                                    <small>{{ session.start_date }}</small>
                                </span>
                                <span class="badge rounded-pill" :class="`status-${session.status}`">
                                    {{ session.status_label }}
                                </span>
                            </Link>
                        </div>
                        <div v-else class="dashboard-empty-state">
                            Belum ada sesi ujian.
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
</template>

<script>
import LayoutAdmin from '../../../Layouts/Admin.vue';
import { Head, Link } from '@inertiajs/inertia-vue3';

export default {
    layout: LayoutAdmin,
    components: {
        Head,
        Link,
    },
    props: {
        stats: Object,
        monthlyActivity: Array,
        recentSessions: Array,
    },
    computed: {
        statCards() {
            return [
                {
                    label: 'Ujian Aktif',
                    value: this.stats.active_exams,
                    icon: 'fa fa-calendar-check',
                    color: 'purple',
                },
                {
                    label: 'Peserta',
                    value: this.stats.participants,
                    icon: 'fa fa-users',
                    color: 'blue',
                },
                {
                    label: 'Soal',
                    value: new Intl.NumberFormat('id-ID').format(this.stats.questions),
                    icon: 'fa fa-layer-group',
                    color: 'violet',
                },
                {
                    label: 'Rata-rata Nilai',
                    value: this.stats.average_grade,
                    icon: 'fa fa-chart-bar',
                    color: 'pink',
                },
            ];
        },
        chartMax() {
            const highestCount = Math.max(...this.monthlyActivity.map((month) => month.count), 0);
            return Math.max(Math.ceil(highestCount / 4) * 4, 4);
        },
        chartDescription() {
            return this.monthlyActivity
                .map((month) => `${month.label}: ${month.count} pengerjaan selesai`)
                .join(', ');
        },
    },
};
</script>

<style scoped>
.dashboard-page {
    --dashboard-purple: #8b21e8;
}

.dashboard-stat-card,
.dashboard-panel {
    border-radius: 1rem;
}

.dashboard-stat-card .card-body {
    min-height: 112px;
    padding: 1.25rem 1.5rem;
}

.dashboard-stat-icon {
    display: flex;
    width: 52px;
    height: 52px;
    flex: 0 0 52px;
    align-items: center;
    justify-content: center;
    border-radius: 16px;
    font-size: 1.35rem;
}

.dashboard-stat-icon.purple {
    color: #8421df;
    background: #f3e5ff;
}

.dashboard-stat-icon.blue {
    color: #3265e8;
    background: #e7edff;
}

.dashboard-stat-icon.violet {
    color: #6b35d5;
    background: #eee8ff;
}

.dashboard-stat-icon.pink {
    color: #c22bcb;
    background: #fae7fb;
}

.dashboard-stat-value {
    margin-top: 0.2rem;
    color: #25213a;
    font-size: 1.6rem;
    font-weight: 750;
    line-height: 1.2;
}

.dashboard-panel .card-body {
    padding: 1.5rem;
}

.chart {
    display: flex;
    height: 280px;
    padding-top: 0.25rem;
}

.chart-y-axis {
    display: flex;
    width: 42px;
    flex-direction: column;
    justify-content: space-between;
    padding: 0 0 27px;
    color: #858198;
    font-size: 0.75rem;
    text-align: right;
}

.chart-bars {
    display: flex;
    flex: 1;
    align-items: stretch;
    justify-content: space-around;
    border-bottom: 1px solid #dedbe8;
    background: repeating-linear-gradient(
        to bottom,
        transparent 0,
        transparent calc(25% - 1px),
        #eeeaf4 calc(25% - 1px),
        #eeeaf4 25%
    );
}

.chart-month {
    display: flex;
    width: 13%;
    flex-direction: column;
    align-items: center;
}

.chart-bar-area {
    display: flex;
    width: 100%;
    flex: 1;
    flex-direction: column;
    align-items: center;
    justify-content: flex-end;
}

.chart-value {
    margin-bottom: 0.3rem;
    color: #5d5680;
    font-size: 0.75rem;
}

.chart-bar {
    width: min(42px, 72%);
    min-height: 0;
    border-radius: 7px 7px 0 0;
    background: linear-gradient(180deg, #c04bf0, #7d18d8);
    box-shadow: 0 5px 12px rgb(124 24 216 / 18%);
    transition: height 0.25s ease;
}

.chart-month-label {
    padding-top: 0.45rem;
    color: #615d72;
    font-size: 0.8rem;
}

.recent-session-list {
    display: flex;
    flex-direction: column;
}

.recent-session {
    display: flex;
    min-height: 76px;
    align-items: center;
    gap: 0.9rem;
    border-bottom: 1px solid #f0eef4;
    color: inherit;
    text-decoration: none;
}

.recent-session:last-child {
    border-bottom: 0;
}

.recent-session:hover {
    color: #7422c7;
}

.recent-session-icon {
    display: flex;
    width: 38px;
    height: 38px;
    flex: 0 0 38px;
    align-items: center;
    justify-content: center;
    border-radius: 12px;
    color: #8720df;
    background: #f3e7ff;
}

.recent-session-info {
    display: flex;
    min-width: 0;
    flex: 1;
    flex-direction: column;
    gap: 0.2rem;
}

.recent-session-info strong {
    overflow: hidden;
    color: #25213a;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.recent-session-info small {
    color: #777387;
}

.status-active {
    color: #18834a;
    background: #dff6e9;
}

.status-upcoming {
    color: #4a43b9;
    background: #e9e7ff;
}

.status-completed {
    color: #7625bd;
    background: #f1e2ff;
}

.dashboard-empty-state {
    padding: 2rem 0;
    color: #777387;
    text-align: center;
}
</style>
