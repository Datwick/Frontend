const template = document.getElementById("topicTemplate");
const topicList = document.getElementById("topics");

for (const topic of topics) {
    const item = template.content.cloneNode(true);
    item.querySelector("a").href = "pages/learn/learn.html?topic=" + encodeURIComponent(topic.id);
    item.querySelector("use").setAttribute("href", "#" + topic.icon);
    item.querySelector("h3").textContent = topic.name;
    const count = topic.cards.length;
    item.querySelector("span").textContent = count === 1 ? "1 Lernkarte" : count + " Lernkarten";
    topicList.append(item);
}
