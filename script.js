function searchJobs() {
    let job = document.getElementById("jobSearch").value.toLowerCase();
    let loc = document.getElementById("locationSearch").value.toLowerCase();

    let cards = document.getElementsByClassName("job-card");

    for (let i = 0; i < cards.length; i++) {
        let text = cards[i].innerText.toLowerCase();

        if (text.includes(job) && text.includes(loc)) {
            cards[i].style.display = "block";
        } else {
            cards[i].style.display = "none";
        }
    }
}