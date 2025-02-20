$("[type='file']").bind("on change", function (e) {
  $(this)
    .closest(".imageUploadContainer")
    .find("img")
    .attr("src", URL.createObjectURL(e.target.files[0]))
    .on(function () {
      URL.revokeObjectURL($(this).src);
    });
});

function formatText(icon) {
  return $(
    '<span><i class=" ' +
      $(icon.element).val() +
      '"></i> ' +
      icon.text +
      "</span>"
  );
}
$(".icon-selectors-add").select2({
  width: "10%",
  templateSelection: formatText,
  templateResult: formatText,
  dropdownParent: $("#addInvestmentModal"),
});

$(".icon-selectors-edit").select2({
  width: "10%",
  templateSelection: formatText,
  templateResult: formatText,
  dropdownParent: $("#editModal"),
});

$(document).ready(function () {
  $("#example").DataTable();
});

document.addEventListener("DOMContentLoaded", function () {
  var currentPage = window.location.pathname;
  currentPage = currentPage.split("/").slice(-1).join("/");
  const allSideMenu = document.querySelectorAll("#sidebar .side-menu.top li a");
  allSideMenu.forEach((item) => {
    if (item.getAttribute("href") === currentPage) {
      item.parentElement.classList.add("active");
    }
    item.addEventListener("click", function () {
      allSideMenu.forEach((i) => {
        i.parentElement.classList.remove("active");
      });
      item.parentElement.classList.add("active");
    });
  });
});
// TOGGLE SIDEBAR
const menuBar = document.querySelector("#content nav .bx.bx-menu");
const sidebar = document.getElementById("sidebar");
const brand = document.querySelector(".brand");
menuBar.addEventListener("click", function () {
  sidebar.classList.toggle("hide");
  if (sidebar.classList.contains("hide")) {
    // Sidebar is hidden
    // Add CSS to .brand when toggle is closed
    brand.style.fontSize = "0";
    brand.style.marginLeft = "0";
  } else {
    // Sidebar is shown
    // Add CSS to .brand when toggle is open
    brand.style.fontSize = "24px";
    brand.style.marginLeft = "1.5em";
  }
});
const searchButton = document.querySelector(
  "#content nav form .form-input button"
);
const searchButtonIcon = document.querySelector(
  "#content nav form .form-input button .bx"
);
const searchForm = document.querySelector("#content nav form");
searchButton.addEventListener("click", function (e) {
  if (window.innerWidth < 576) {
    e.preventDefault();
    searchForm.classList.toggle("show");
    if (searchForm.classList.contains("show")) {
      searchButtonIcon.classList.replace("bx-search", "bx-x");
    } else {
      searchButtonIcon.classList.replace("bx-x", "bx-search");
    }
  }
});
if (window.innerWidth < 768) {
  sidebar.classList.add("hide");
} else if (window.innerWidth > 576) {
  searchButtonIcon.classList.replace("bx-x", "bx-search");
  searchForm.classList.remove("show");
}
window.addEventListener("resize", function () {
  if (this.innerWidth > 576) {
    searchButtonIcon.classList.replace("bx-x", "bx-search");
    searchForm.classList.remove("show");
  }
});
const switchMode = document.getElementById("switch-mode");
switchMode.addEventListener("change", function () {
  if (this.checked) {
    document.body.classList.add("dark");
  } else {
    document.body.classList.remove("dark");
  }
});
// calendar
document.addEventListener("DOMContentLoaded", function () {
var d = new Date();
var date_arrangment = d.toDateString().match(/([\w\d]*)/g);
var current_date = {
  day: date_arrangment[0],
  month: date_arrangment[2],
  date: date_arrangment[4],
  year: date_arrangment[6],
};

document.getElementsByClassName("date")[0].innerHTML = current_date.date;
document.getElementsByClassName("month")[0].innerHTML = current_date.month;
document.getElementsByClassName("year")[0].innerHTML = current_date.year;
var datelist = "",
  calendar = "";

function getday() {
  // this is if the month is feb cuz it cld be 28 29 30
  if (d.getMonth() == 2) {
    if (current_date.year % 4 == 0) {
      if (current_date.year % 100 == 0) {
        return 29;
      }
      if (current_date.year % 400 != 0) {
        return 28;
      } else {
        return 29;
      }
    } else {
      return 28;
    }
  }
  return 0;
}

var feb = getday();
var days = [
  "31",
  feb,
  "31",
  "30",
  "31",
  "30",
  "31",
  "31",
  "30",
  "31",
  "30",
  "31",
];
var dayname = ["Sun", "Mon", "Tues", "Wednes", "Thurs", "Fri", "Satur"];

for (var i = 0; i < days[d.getMonth()] * 1; i++) {
  if (i + 1 == current_date.date) {
    cur = " today";
  } else {
    cur = "";
  }
  datelist += "<li class = 'date-small" + cur + "'>" + (i + 1) + "</li>"; // printing date-small li
}

var fill = (days[d.getMonth()] * 1) % 7;
for (i = 0; i <= fill; ++i) {
  datelist += "<li class = 'date-small'>&nbsp;</li>";
}
calendar += "<div class='day-full'>" + dayname[d.getDay()] + "day</div>";
document.getElementsByClassName("calendar")[0].innerHTML += calendar;
document.getElementsByClassName("datelist")[0].innerHTML = datelist;
});
// calendar
// apex chart
// Chart1: Revenue vs Orders
var revenueVsOrdersOptions = {
  series: [
    {
      name: "Revenue",
      data: [
        4500, 5200, 3800, 2400, 3300, 2600, 2100, 2000, 600, 800, 1500, 1000,
      ],
      color: "#d3f56a",
    },
    {
      name: "Orders",
      data: [
        3500, 4100, 6200, 4200, 1300, 1800, 2900, 3700, 3600, 5100, 3200, 35,
      ],
      color: "#da5538",
    },
  ],
  chart: {
    height: 350,
    type: "line",
    zoom: {
      enabled: false,
    },
  },
  dataLabels: {
    enabled: false,
  },
  legend: {
    tooltipHoverFormatter: function (val, opts) {
      return (
        val +
        " - " +
        opts.w.globals.series[opts.seriesIndex][opts.dataPointIndex]
      );
    },
  },
  markers: {
    size: 0,
    hover: {
      sizeOffset: 6,
    },
  },
  xaxis: {
    categories: [
      "Jan",
      "Feb",
      "Mar",
      "Apr",
      "May",
      "Jun",
      "Jul",
      "Aug",
      "Sep",
      "Oct",
      "Nov",
      "Dec",
    ],
  },
  tooltip: {
    y: [
      {
        title: {
          formatter: function (val) {
            return "$" + val;
          },
        },
      },
      {
        title: {
          formatter: function (val) {
            return val + " orders";
          },
        },
      },
    ],
  },
  grid: {
    borderColor: "#f1f1f1",
  },
};

var revenueVsOrdersChart = new ApexCharts(
  document.querySelector("#revenueVsOrdersDashboard"),
  revenueVsOrdersOptions
);
revenueVsOrdersChart.render();

// Chart2: Sales By Category
var saleCategoryOptions = {
  series: [60, 30, 20],
  labels: ["Electronics", "Laptops", "iPhones"],
  chart: {
    type: "donut",
  },
  colors: ["#da5538", "#2a4b52", "#d3f56a"],
  dataLabels: {
    enabled: false,
  },
  plotOptions: {
    pie: {
      donut: {
        labels: {
          show: true,
          name: {
            show: true,
            fontSize: "14px",
            offsetY: 5,
          },
          value: {
            show: true,
            fontSize: "14px",
            offsetY: -18,
          },
          total: {
            show: false,
          },
        },
      },
    },
  },
  legend: {
    position: "bottom",
  },
  responsive: [
    {
      breakpoint: 480,
      options: {
        chart: {
          width: 200,
        },
        legend: {
          position: "bottom",
        },
      },
    },
  ],
};

var saleCategoryChart = new ApexCharts(
  document.querySelector("#saleCategory"),
  saleCategoryOptions
);
saleCategoryChart.render();
// apex chart
