// Using Highcharts
function totalDocChart() {
    Highcharts.chart('Chart', {
        chart: {
            type: 'column'
        },
        title: {
            text: 'Jumlah Kerja Sama Berdasarkan Lingkup',
            align: 'left'
        },
        xAxis: {
            categories: ['Nasional','Internasional'],
            gridLineWidth: 0,
            lineWidth: 1,
            labels: {
                style: {
                    fontSize: '1em'
                }
            }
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
        plotOptions: {
            column: {
                pointPadding: 0.4,
            }
        },
        legend: {
            enabled: false
        },
        credits: {
            enabled: false
        },
        series: [{
            name: 'Total',
            data: [totalDocNational,totalDocInternational]
        }],
        responsive: {
            rules: [{
                condition: {
                    maxWidth: 500
                },
                chartOptions: {
                    legend: {
                        align: 'center',
                        verticalAlign: 'bottom',
                        layout: 'horizontal'
                    }
                }
            }]
        },
    });
}
