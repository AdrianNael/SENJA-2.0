// Using Highcharts
function yearsBasedChart() {
    Highcharts.chart('Chart', {
        chart: {
            type: 'column'
        },
        title: {
            text: 'Jumlah Kerja Sama per Tahun',
            align: 'left'
        },
        xAxis: {
            categories: Object.keys(totalDocPerYear),
            gridLineWidth: 0,
            lineWidth: 1,
            labels: {
                style: {
                    fontSize: '0.9em'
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
        legend: {
            enabled: false
        },
        tooltip: {
            headerFormat: '',
            pointFormat: '<b>{point.y}</b>'
        },
        plotOptions: {
            column: {
                borderRadius: '10%',
            }
        },
        credits: {
            enabled: false
        },
        series: [{
            name: '',
            data: Object.values(totalDocPerYear)
        }],
        accessibility: {
            enabled: false,
        },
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
