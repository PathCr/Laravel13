(function (){
    var script = document.currentScript; // текущий выполняемый <script>
    var siteKey = script.getAttribute('data-site'); // получаю значение аттрибута

    var url = new URL(script.src); // http://localhost/login
    var apiBase = url.origin; // http://localhost

    var widgetContainer = document.createElement("div");
    var parent = script.parentNode;

    parent.insertBefore(widgetContainer, script.nextElementSibling);
    var reviewUrl = apiBase + "/api/widget" + "/" + siteKey + "/reviews";

    fetch(reviewUrl)
        .then(function (response){
            return response.json();
        })
        .then(function (data) {
            data.data.forEach(function (review) {
                var element = document.createElement("p");
                element.textContent = `Имя: ${review.author_name}
                    Рейтинг: ${review.rating}
                Текст: ${review.text}`;
                widgetContainer.appendChild(element);
            })
        })

})();
