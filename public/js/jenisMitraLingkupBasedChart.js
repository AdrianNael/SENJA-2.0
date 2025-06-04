// Using Highcharts
function jenisMitraLingkupBasedChart() {
    Highcharts.chart('Chart', {
        chart: {
            type: 'bar'
        },
        title: {
            text: 'Jumlah Kerja Sama Berdasarkan Jenis Mitra',
            align: 'left'
        },
        xAxis: {
            categories: Object.values(namaJenisMitra),
            gridLineWidth: 0,
            lineWidth: 1
        },
        yAxis: {
            min: 0,
            title: {
                text : ""
            },
            labels: {
                overflow: 'justify'
            },
            gridLineWidth: 1
        },
        tooltip: {
        },
        plotOptions: {
            bar: {
                borderRadius: '50%',
                groupPadding: 0.1
            }
        },
        legend: {
            layout: 'vertical',
            align: 'right',
            verticalAlign: 'top',
            x: -20,
            y: 80,
            floating: true,
            borderWidth: 1,
            backgroundColor:
                Highcharts.defaultOptions.legend.backgroundColor || '#FFFFFF',
            shadow: true
        },
        credits: {
            enabled: false
        },
        series: [{
            name: 'International',
            data: Object.values(totalInternationalLingkupBased)
        }, {
            name: 'National',
            data: Object.values(totalNationalLingkupBased)
        }],
        responsive: {
            rules: [{
                condition: {
                    maxWidth: 500
                },
                chartOptions: {
                    legend: {
                        layout: 'horizontal',
                        align: 'center',
                        verticalAlign: 'bottom',
                    }
                }
            }]
        },
    });
}
