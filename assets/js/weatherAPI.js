$(document).ready(function () {
    let country_list = $('#country');
    country_list.selectize({});

    $(document).on('click', '#search', function () {
        let city_name = $('#city').val();
        let country = $('#country').val();

        if (city_name && country)
        {
            $.ajax('/data/POST/weatherData.php', {
                method: "POST",
                data: {
                    city_name: city_name,
                    country: country
                },
                success:function (response) {
                    console.log(response);
                }
            })
        } else {
            return alert('important data is missing, check input');
        }
    })
});