const topicId = new URLSearchParams(location.search).get("topic");
const selectedTopic = topics.find(topic => topic.id === topicId);
const cards = selectedTopic ? selectedTopic.cards : topics.flatMap(topic => topic.cards);
const question = document.getElementById("question");
const answer = document.getElementById("answer");
const previous = document.getElementById("previous");
const next = document.getElementById("next");
let index = 0;

if (selectedTopic) {
    document.getElementById("lessonTitle").textContent = selectedTopic.name;
}

function showCard() {
    document.getElementById("counter").textContent = `Karte ${index + 1} von ${cards.length}`;
    question.textContent = cards[index][0];
    answer.hidden = true;
    answer.textContent = cards[index][1];
    previous.disabled = index === 0;
    next.textContent = "Antwort zeigen";
}

previous.addEventListener("click", () => {
    index--;
    showCard();
});

next.addEventListener("click", () => {
    if (answer.hidden) {
        answer.hidden = false;
        next.textContent = index === cards.length - 1 ? "Von vorne beginnen" : "Nächste Karte";
    } else {
        index = (index + 1) % cards.length;
        showCard();
    }
});

if (cards.length) {
    showCard();
} else {
    question.textContent = "Hier gibt es noch keine Lernkarten.";
    previous.hidden = true;
    next.hidden = true;
}
