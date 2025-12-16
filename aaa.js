const WEATHER_KEY = "0e023e5fbab0aed09fe7be0b76666c05";

let currentRate = null;
let currentCurrency = null;

async function searchDestination() {
    const city = document.getElementById("city").value.toLowerCase();

    if (!city) {
        alert("Enter a city");
        return;
    }

  
    const weatherRes = await fetch(
        `https://api.openweathermap.org/data/2.5/weather?q=${city}&appid=${WEATHER_KEY}&units=metric`
    );
    const weather = await weatherRes.json();

    document.getElementById("weather").innerText =
        `Weather: ${weather.main.temp}°C, ${weather.weather[0].description}`;


    const currencyMap = {
        boracay: "PHP",
        "el nido": "PHP",
        cebu: "PHP",
        bohol: "PHP",
        baguio: "PHP",
        siargao: "PHP",
        vigan: "PHP",
        tagaytay: "PHP",
        sagada: "PHP",
        "la union": "PHP",

        tokyo: "JPY",
        osaka: "JPY",
        seoul: "KRW",
        singapore: "SGD",
        "hong kong": "HKD",
        paris: "EUR",
        london: "GBP",
        rome: "EUR",
        bangkok: "THB",
        dubai: "AED"
    };

    currentCurrency = currencyMap[city];

    if (!currentCurrency) {
        document.getElementById("currency").innerText =
            "Currency data unavailable for this destination.";
        currentRate = null;
        return;
    }


    const rateRes = await fetch("https://open.er-api.com/v6/latest/USD");
    const rateData = await rateRes.json();

    currentRate = rateData.rates[currentCurrency];

    document.getElementById("currency").innerText =
        `1 USD = ${currentRate} ${currentCurrency}`;


    document.getElementById("conversionResult").innerText = "";
}


function convertCurrency() {
    const usd = document.getElementById("usdAmount").value;

    if (!currentRate || !usd) {
        document.getElementById("conversionResult").innerText =
            "Please check travel info first.";
        return;
    }

    const result = (usd * currentRate).toFixed(2);

    document.getElementById("conversionResult").innerText =
        `${usd} USD = ${result} ${currentCurrency}`;
}
