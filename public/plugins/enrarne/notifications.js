setInterval(function () {
    $.ajax({
        url: "{{ route('notifications') }}",
        type: "GET",
        dataType: "json",
        success: function (response) {
            // Clear the existing content of the notification container
            $("#notification-container").empty();
            $("#notification-badge").text(response.length);
            // Loop through each notification and add it to the container
            $.each(response, function (index, notification) {
                // Create an HTML element for the notification
                let notificationElement = $('<div class="notification"></div>');

                // Get the user name and image URL from the notification data
                let userName = notification.name;
                let userImage = notification.image_url;

                // Create an img element for the user image
                let userImageElement = $('<img class="user-image">');
                userImageElement.attr(
                    "src",
                    "{{ asset('resources/images/profile-25.jpeg') }}",
                );

                // Create a span element for the user name
                let userNameElement = $('<span class="user-name"></span>');
                userNameElement.text(userName);

                // Add the user image and name elements to the notification element
                notificationElement.append(userImageElement);
                notificationElement.append(userNameElement);

                // Add the notification element to the container
                $("#notification-container").append(notificationElement);
            });
        },

        error: function (xhr, status, error) {
            console.log(xhr.responseText);
        },
    });
}, 1000);
