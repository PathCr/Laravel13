(function () {
    var script = document.currentScript;
    var siteKey = script.getAttribute("data-site");

    var url = new URL(script.src);
    var apiBase = url.origin;
    var reviewUrl = apiBase + "/api/widget/" + siteKey + "/reviews";

    var widgetContainer = document.createElement("div");
    script.parentNode.insertBefore(widgetContainer, script.nextElementSibling);

    createForm();
    loadReviews();

    function loadReviews() {
        clearReviews();

        fetch(reviewUrl)
            .then(function (response) {
                return response.json();
            })
            .then(function (data) {
                data.data.forEach(function (review) {
                    renderReview(review);
                });
            });
    }

    function clearReviews() {
        widgetContainer.querySelectorAll("p").forEach(function (element) {
            element.remove();
        });
    }

    function renderReview(review) {
        var element = document.createElement("p");

        element.textContent =
            "Имя: " + review.author_name +
            "\nРейтинг: " + review.rating +
            "\nТекст: " + review.text;

        widgetContainer.appendChild(element);
    }

    function createForm() {
        var widgetForm = document.createElement("form");

        var inputName = document.createElement("input");
        inputName.name = "author_name";
        inputName.type = "text";
        inputName.placeholder = "Имя автора";

        var errorName = document.createElement("div");
        errorName.style.color = "red";

        var inputRating = document.createElement("input");
        inputRating.name = "rating";
        inputRating.type = "number";
        inputRating.min = 1;
        inputRating.max = 5;
        inputRating.placeholder = "Рейтинг";

        var errorRating = document.createElement("div");
        errorRating.style.color = "red";

        var inputText = document.createElement("textarea");
        inputText.name = "text";
        inputText.placeholder = "Текст отзыва";

        var errorText = document.createElement("div");
        errorText.style.color = "red";

        var inputWebsite = document.createElement("input");
        inputWebsite.name = "website";
        inputWebsite.type = "text";
        inputWebsite.style.display = "none";

        var submitButton = document.createElement("button");
        submitButton.type = "submit";
        submitButton.textContent = "Отправить";

        widgetForm.appendChild(inputName);
        widgetForm.appendChild(errorName);

        widgetForm.appendChild(inputRating);
        widgetForm.appendChild(errorRating);

        widgetForm.appendChild(inputText);
        widgetForm.appendChild(errorText);

        widgetForm.appendChild(inputWebsite);
        widgetForm.appendChild(submitButton);

        widgetContainer.appendChild(widgetForm);

        widgetForm.addEventListener("submit", function (event) {
            event.preventDefault();

            submitReview(
                {
                    author_name: inputName.value,
                    rating: inputRating.value,
                    text: inputText.value,
                    website: inputWebsite.value
                },
                widgetForm,
                {
                    name: errorName,
                    rating: errorRating,
                    text: errorText
                }
            );
        });
    }

    function submitReview(reviewData, widgetForm, errorElements) {

        errorElements.name.textContent = "";
        errorElements.rating.textContent = "";
        errorElements.text.textContent = "";

        fetch(reviewUrl, {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify(reviewData)
        })
            .then(function (response) {
                return response.json().then(function (data) {
                    return {
                        ok: response.ok,
                        data: data
                    };
                });
            })
            .then(function (result) {

                if (result.ok) {

                    alert(result.data.message);

                    widgetForm.reset();

                    loadReviews();

                    return;
                }

                var errors = result.data.errors;

                if (errors.author_name) {
                    errorElements.name.textContent = errors.author_name[0];
                }

                if (errors.rating) {
                    errorElements.rating.textContent = errors.rating[0];
                }

                if (errors.text) {
                    errorElements.text.textContent = errors.text[0];
                }

            });
    }

})();
