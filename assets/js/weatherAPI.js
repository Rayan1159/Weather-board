$(document).ready(function () {


    let country_list = $('#country');
    country_list.selectize({
        persist: false,
        onDropdownOpen: function ($dropdown) {
            $dropdown.stop().hide().slideToggle();
        },
    });

    $(document).on('click', '#search', function () {
        let city_name = $('#city').val();
        let country = $('#country').val();

        if (city_name && country) {
            $.ajax('/data/POST/weatherData.php', {
                method: "POST",
                data: {
                    city_name: city_name,
                    country: country
                },
                success:function (response) {
                    let array = JSON.parse(response);
                    console.log(response);

                    if (array.temperature === -17.8) {
                        return false;
                    } else {

                        if (response && array) {

                            let temperature = array.temperature;
                            let max_temperature = array.max_temperature;
                            let min_temperature = array.min_temperature;

                            if (temperature && max_temperature && min_temperature) {
                                let min = $('#minimum_temperature');
                                let current = $('#current_temperature');
                                let max = $('#max_temperature');

                                min.html(min_temperature + "°c");
                                current.html(temperature + "°c");
                                max.html(max_temperature + "°c");
                            }
                            console.log(temperature, max_temperature, min_temperature)
                        }
                    }
                }
            })
        } else {
            return alert('important data is missing, check input');
        }
    })
});