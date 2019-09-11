$(document).ready(function () {
    let country_list = $('#country');
    country_list.selectize({});

    $(document).on('click', '#search', function () {
        let city_name = $('#city');
        let country = $('#country');

        if (city_name && country)
        {
            let ajax = $.ajax('data/POST/weatherData.php', {
                method: "POST",
                data: {
                    city_name: city_name,
                    country: country
                },
                success:function (getResponse) {
                    console.log(JSON.parse(JSON.stringify(getResponse)));
                }
            })
        } else {
            return alert('important data is missing, check input');
        }
    })
});