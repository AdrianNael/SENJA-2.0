(async () => {
    const topology = await fetch(
        'https://code.highcharts.com/mapdata/custom/world.topo.json'
    ).then(response => response.json());

    Highcharts.mapChart('geoChart', {
        chart: {
            map: topology
        },
        title: {
            text: 'Total Kerja Sama Aktif',
            align: 'left'
        },
        credits: {
            enabled: false
        },
        legend: {
            enabled: false
        },
        plotOptions: {
            mappoint: {
                marker: {
                    lineWidth: 1,
                    lineColor: '#000',
                    symbol: 'mapmarker',
                    radius: 5,
                },
                dataLabels: {
                    enabled: false
                }
            }
        },
        tooltip: {
            headerFormat: '',
            pointFormat: '<b>{point.name}</b><br>Total : {point.y}<br>',
        },
        series: [{
            name: 'Basemap',
            borderColor: '#A0A0A0',
            states: {
                inactive: {
                    enabled: false
                }
            },
        },{
            // data: negaraKerjasama,
            // // contoh data
            // // data: [["IDN",67]],
            // keys: ["code","value"],
            // joinBy: ['iso-a3', 'code'],

            name: 'Countries',
            color: 'rgb(124, 181, 236)',
            data: negaraKerjasama,
            type: 'mappoint',
        }]
    });

})();
