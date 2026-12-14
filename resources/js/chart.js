import {
    Chart,
    BarController,
    DoughnutController,
    LineController,
    BarElement,
    ArcElement,
    LineElement,
    PointElement,
    CategoryScale,
    LinearScale,
    Filler,
    Tooltip,
    Legend
} from 'chart.js';

// Mendaftarkan hanya komponen yang digunakan untuk efisiensi ukuran bundel (tree shaking)
Chart.register(
    BarController,
    DoughnutController,
    LineController,
    BarElement,
    ArcElement,
    LineElement,
    PointElement,
    CategoryScale,
    LinearScale,
    Filler,
    Tooltip,
    Legend
);

// Ekspos ke window agar bisa diakses oleh skrip di dalam tag <script> pada blade template
window.Chart = Chart;
