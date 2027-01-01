var optionsProfileVisit = {
	annotations: {
		position: 'back'
	},
	dataLabels: {
		enabled:false
	},
	chart: {
		type: 'bar',
		height: 300
	},
	fill: {
		opacity:1
	},
	plotOptions: {
	},
	series: [{
		name: 'sales',
		data: [9,20,30,20,10,20,30,20,10,20,30,20]
	}],
	colors: '#3b9a6d',
	xaxis: {
		categories: ["Jan","Feb","Mar","Apr","May","Jun","Jul", "Aug","Sep","Oct","Nov","Dec"],
	},
}
let optionsVisitorsProfile  = {
	series: [70, 30],
	labels: ['Male', 'Female'],
	colors: ['#3b9a6d','#55c6e8'],
	chart: {
		type: 'donut',
		width: '100%',
		height:'350px'
	},
	legend: {
		position: 'bottom'
	},
	plotOptions: {
		pie: {
			donut: {
				size: '30%'
			}
		}
	}
}

var optionsEurope = {
	series: [{
		name: 'series1',
		data: [310, 800, 600, 430, 540, 340, 605, 805,430, 540, 340, 605]
	}],
	chart: {
		height: 80,
		type: 'area',
		toolbar: {
			show:false,
		},
	},
	colors: ['#5350e9'],
	stroke: {
		width: 2,
	},
	grid: {
		show:false,
	},
	dataLabels: {
		enabled: false
	},
	xaxis: {
		type: 'datetime',
		categories: ["2018-09-19T00:00:00.000Z", "2018-09-19T01:30:00.000Z", "2018-09-19T02:30:00.000Z", "2018-09-19T03:30:00.000Z", "2018-09-19T04:30:00.000Z", "2018-09-19T05:30:00.000Z", "2018-09-19T06:30:00.000Z","2018-09-19T07:30:00.000Z","2018-09-19T08:30:00.000Z","2018-09-19T09:30:00.000Z","2018-09-19T10:30:00.000Z","2018-09-19T11:30:00.000Z"],
		axisBorder: {
			show:false
		},
		axisTicks: {
			show:false
		},
		labels: {
			show:false,
		}
	},
	show:false,
	yaxis: {
		labels: {
			show:false,
		},
	},
	tooltip: {
		x: {
			format: 'dd/MM/yy HH:mm'
		},
	},
};

let optionsAmerica = {
	...optionsEurope,
	colors: ['#008b75'],
}
let optionsIndonesia = {
	...optionsEurope,
	colors: ['#dc3545'],
}



var elVisitorArea = document.querySelector("#chart-visitor-area");
if (elVisitorArea) {
	var initialChart = { labels: [], data: [], total: 0 };
	if (elVisitorArea.dataset.initial) {
		try {
			initialChart = JSON.parse(elVisitorArea.dataset.initial);
		} catch (e) {}
	}

	var visitorAreaOptions = {
		series: [{
			name: 'Pengunjung',
			data: initialChart.data || []
		}],
		chart: {
			height: 280,
			type: 'area',
			toolbar: { show: false },
			zoom: { enabled: false }
		},
		colors: ['#3b9a6d'],
		stroke: {
			curve: 'smooth',
			width: 2.5
		},
		fill: {
			type: 'gradient',
			gradient: {
				shadeIntensity: 1,
				opacityFrom: 0.42,
				opacityTo: 0.04,
				stops: [0, 95, 100]
			}
		},
		dataLabels: { enabled: false },
		grid: {
			borderColor: '#edf2f7',
			strokeDashArray: 4
		},
		xaxis: {
			categories: initialChart.labels || [],
			axisBorder: { show: false },
			axisTicks: { show: false }
		},
		yaxis: {
			min: 0,
			forceNiceScale: true,
			labels: {
				formatter: function (val) {
					return Math.floor(val);
				}
			}
		},
		tooltip: {
			y: {
				formatter: function (val) {
					return val + ' pengunjung';
				}
			}
		}
	};

	var visitorChart = new ApexCharts(elVisitorArea, visitorAreaOptions);
	visitorChart.render();

	var rangeSelect = document.getElementById('visitorRangeSelect');
	var periodTotalEl = document.getElementById('visitorPeriodTotal');
	var baseUrl = elVisitorArea.dataset.url;

	if (rangeSelect) {
		rangeSelect.addEventListener('change', function () {
			var range = rangeSelect.value;

			fetch(baseUrl + '?range=' + encodeURIComponent(range), {
				headers: { 'X-Requested-With': 'XMLHttpRequest' }
			})
				.then(function (res) { return res.json(); })
				.then(function (payload) {
					visitorChart.updateOptions({
						xaxis: { categories: payload.labels || [] }
					});
					visitorChart.updateSeries([{
						name: 'Pengunjung',
						data: payload.data || []
					}]);
					if (periodTotalEl) {
						periodTotalEl.textContent = Number(payload.total || 0).toLocaleString('id-ID');
					}
				})
				.catch(function () {});
		});
	}
}
var elVisitorsProfile = document.getElementById('chart-visitors-profile');
if (elVisitorsProfile) {
	new ApexCharts(elVisitorsProfile, optionsVisitorsProfile).render();
}
var elEurope = document.querySelector("#chart-europe");
if (elEurope) {
	new ApexCharts(elEurope, optionsEurope).render();
}
var elAmerica = document.querySelector("#chart-america");
if (elAmerica) {
	new ApexCharts(elAmerica, optionsAmerica).render();
}
var elIndonesia = document.querySelector("#chart-indonesia");
if (elIndonesia) {
	new ApexCharts(elIndonesia, optionsIndonesia).render();
}