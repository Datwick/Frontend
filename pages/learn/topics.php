<?php
require __DIR__ . '/../../auth/session.php';
if (!$user) {
    http_response_code(403);
    exit;
}
header('Content-Type: application/javascript; charset=utf-8');
?>
// Home and the study page share this list. Each card contains a question and an answer.
const topics = [
    {
        id: "programming",
        icon: "code",
        name: "Programmierung",
        cards: [
            ["Was ist eine Variable?", "Eine Variable gibt einem Wert einen Namen. So kannst du zum Beispiel mit score = 5 einen Punktestand speichern und später wieder abrufen."],
            ["Was macht eine Schleife?", "Sie führt einen Codeblock mehrfach aus, zum Beispiel einmal für jedes Element einer Liste."],
            ["Wozu dient eine Funktion?", "Sie fasst Anweisungen zusammen, die du mit unterschiedlichen Eingaben wiederverwenden kannst."]
        ]
    },
    {
        id: "databases",
        icon: "database",
        name: "Datenbanken",
        cards: [
            ["Was ist ein Primärschlüssel?", "Eine Spalte oder Kombination von Spalten, die jede Zeile einer Tabelle eindeutig identifiziert."],
            ["Wozu dient ein Fremdschlüssel?", "Er verweist auf einen Schlüssel in einer Tabelle. Zum Beispiel kann eine Bestellung über die Kunden-ID mit einem Kunden verknüpft sein."],
            ["Wie filterst du Zeilen in einer SQL-Abfrage?", "Mit WHERE legst du eine Bedingung fest. SELECT * FROM books WHERE year = 2025 liefert nur Bücher aus dem Jahr 2025."]
        ]
    },
    {
        id: "networks",
        icon: "network",
        name: "Netzwerktechnik",
        cards: [
            ["Welche Aufgabe hat DNS?", "Das Domain Name System übersetzt Domainnamen in IP-Adressen und stellt weitere Informationen zu Domains bereit."],
            ["Was macht ein Router?", "Er leitet Datenpakete zwischen Netzwerken weiter. Die Zieladresse hilft ihm, den nächsten Weg zu bestimmen."],
            ["Wofür steht LAN?", "Local Area Network. Das ist ein lokales Netzwerk, zum Beispiel in einem Schulgebäude."]
        ]
    }
];
