# CPIT-405 Lab 11: Ajax (DOM, XML, JSON, PHP)

Fares Alhazmy, 2335994

## Lab assessment

| Task | File |
|---|---|
| 1. The table as a PHP array with keys | `models/students.php` |
| 2. The table as JSON (`json_encode`) and XML (`DOMDocument`) | `controllers/students.php` |
| 3. Ajax request, response shown in the console | `index.html`, `js/script.js` |

The page shows the three ways of the course notes:

- `XMLHttpRequest`: GET, JSON (also runs when the page opens)
- `fetch` with promises: GET, XML parsed with `DOMParser`
- `fetch` with `async`/`await`: POST (the new row is returned but not saved)

## Homework

Folder: `2335994_fares-cpit405-lab-assignment3/` (stoX). Deleting a holding now uses Ajax:

1. Clicking **Yes, delete** sends a `fetch` POST request.
2. `controllers/delete_holding.php` reads the parameters.
3. `HoldingModel::remove()` deletes the row and returns an array.
4. The controller prints the result and the new totals as JSON.
5. `js/script.js` removes the row and updates the count, summary cards and charts, or shows that
   the request failed.

Without JavaScript the same form still works through `controllers/holdings.php`.

## When to use Ajax

Use it to update part of a page without reloading it, such as search suggestions or deleting one
row. Do not use it when the whole page changes anyway (a normal link or form is simpler), or for
content that must be there without JavaScript.

## Screenshots

*The prices are sample values, not real market prices.*

### Lab page, after the POST request

![Lab page with the table returned by the POST request](screenshots/lab-ajax.png)

### Homework: confirming a delete

![Dashboard asking to confirm deleting a holding](screenshots/delete-confirm.png)

### Homework: after the Ajax request succeeded

![Dashboard with the row removed and totals updated](screenshots/delete-done.png)

### Homework: when the request fails

The failure was simulated.

![Dashboard showing that the request failed](screenshots/delete-failed.png)

## How to run

1. Start MySQL from the XAMPP Control Panel.
2. Import `2335994_fares-cpit405-lab-assignment3/Documents/db-install-statements.sql`.
3. From this folder:

   ```powershell
   C:\xampp\php\php.exe -S localhost:8411
   ```

4. Open http://localhost:8411
