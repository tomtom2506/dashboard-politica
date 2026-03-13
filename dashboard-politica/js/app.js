const container = document.getElementById("news-container");
const status = document.getElementById("status");

fetch("api/api_politica.php")

.then(response => response.json())

.then(data => {

    if(data.status !== "ok"){
        status.innerHTML = "Servizio momentaneamente non disponibile";
        return;
    }

    data.data.forEach(news => {

        let article = document.createElement("div");
        article.className = "news";

        article.innerHTML = `
        <h3>${news.title}</h3>
        <p>${news.description}</p>
        <small>${news.source} | ${news.date}</small>
        <br>
        <a href="${news.link}" target="_blank">Leggi</a>
        `;

        container.appendChild(article);

    });

})

.catch(error => {

    status.innerHTML = "Errore nel caricamento delle notizie";

});