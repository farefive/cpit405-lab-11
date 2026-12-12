/*
 * Student name: Fares Alhazmy
 * Student ID:   2335994
 * CPIT-405 Lab 11: Ajax with XMLHttpRequest, fetch with promises and fetch with async/await.
 */

const URL_STUDENTS = 'controllers/students.php';
const tableBody = document.getElementById('students');
const statusText = document.getElementById('status');
const addForm = document.getElementById('add-form');

// Fill the table through the DOM. innerText never runs what the server sends.
function showStudents(students) {
  tableBody.innerHTML = '';
  students.forEach((student) => {
    const row = tableBody.insertRow();
    row.insertCell().innerText = student.name;
    row.insertCell().innerText = student.total;
  });
}

function showStatus(message, failed) {
  statusText.innerText = message;
  statusText.className = failed ? 'error' : '';
}

function showFailure(error) {
  console.error(error);
  showStatus('The request failed: ' + error.message, true);
}

// 1. XMLHttpRequest, JSON response
function getWithXHR() {
  const xhr = new XMLHttpRequest();
  xhr.onreadystatechange = function () {
    if (xhr.readyState !== 4) return; // 4 = DONE
    if (xhr.status !== 200) {
      showFailure(new Error('status ' + xhr.status));
      return;
    }
    try {
      const students = JSON.parse(xhr.responseText);
      console.log('XMLHttpRequest, JSON:', students);
      showStudents(students);
      showStatus('Loaded JSON with XMLHttpRequest.');
    } catch (error) {
      showFailure(error);
    }
  };
  xhr.open('GET', URL_STUDENTS, true); // true = asynchronous
  xhr.send();
}

// 2. fetch with promises, XML response
function parseStudentsXML(text) {
  const xml = new DOMParser().parseFromString(text, 'application/xml');
  if (xml.querySelector('parsererror')) {
    throw new Error('the XML could not be parsed');
  }
  return Array.from(xml.getElementsByTagName('student'), (node) => ({
    name: node.getElementsByTagName('name')[0].textContent,
    total: Number(node.getElementsByTagName('total')[0].textContent),
  }));
}

function getWithFetch() {
  fetch(URL_STUDENTS + '?format=xml')
    .then((response) => {
      // fetch only rejects on network errors, so check the status too
      if (!response.ok) throw new Error('status ' + response.status);
      return response.text();
    })
    .then((text) => {
      console.log(text);
      const students = parseStudentsXML(text);
      console.log('fetch, XML:', students);
      showStudents(students);
      showStatus('Loaded XML with fetch.');
    })
    .catch(showFailure);
}

// 3. fetch with async/await, POST request
async function postWithAsyncAwait() {
  try {
    const response = await fetch(URL_STUDENTS, { method: 'POST', body: new FormData(addForm) });
    const data = await response.json();
    if (!response.ok) throw new Error(data.error);
    console.log('fetch POST, JSON:', data);
    showStudents(data);
    showStatus('Sent with POST.');
  } catch (error) {
    showFailure(error);
  }
}

document.getElementById('xhr-button').addEventListener('click', getWithXHR);
document.getElementById('fetch-button').addEventListener('click', getWithFetch);
addForm.addEventListener('submit', (event) => {
  event.preventDefault(); // stay on the page
  postWithAsyncAwait();
});

// The lab task: request the PHP script and display the JSON in the console
getWithXHR();
