<?php
/*
 * Student name: Fares Alhazmy
 * Student ID:   2335994
 * Controller: answers the Ajax requests.
 *   GET  students.php             the table as JSON
 *   GET  students.php?format=xml  the table as XML
 *   POST students.php             name and total; answers with the table plus that row (JSON)
 */

require_once __DIR__ . "/../models/students.php";

function send_json(array $data, int $status = 200): void
{
    http_response_code($status);
    header("Content-Type: application/json; charset=utf-8");
    echo json_encode($data);
}

// Builds <students><student><name/><total/></student>...</students>
function students_to_xml(array $students): string
{
    $doc = new DOMDocument("1.0", "UTF-8");
    $root = $doc->appendChild($doc->createElement("students"));
    foreach ($students as $student) {
        $node = $root->appendChild($doc->createElement("student"));
        foreach ($student as $key => $value) {
            // A text node escapes characters such as < and &
            $node->appendChild($doc->createElement($key))
                 ->appendChild($doc->createTextNode((string) $value));
        }
    }
    return $doc->saveXML();
}

$students = get_students();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = $_POST["name"] ?? "";
    $name = is_string($name) ? trim($name) : "";
    $total = $_POST["total"] ?? "";

    if ($name === "" || strlen($name) > 50 || !is_numeric($total) || $total < 0 || $total > 1000) {
        send_json(array("error" => "Enter a name and a total from 0 to 1000."), 422);
    } else {
        // The lab keeps the data in an array, so the new row is not saved
        $students[] = array("name" => $name, "total" => (float) $total);
        send_json($students);
    }
} elseif (($_GET["format"] ?? "") === "xml") {
    header("Content-Type: application/xml; charset=utf-8");
    echo students_to_xml($students);
} else {
    send_json($students);
}
