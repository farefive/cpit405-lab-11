/* Student name: Fares Alhazmy | Student ID: 2335994 */

// Dashboard: double-click a row to edit it, Escape cancels
document.querySelectorAll('tr[data-edit]').forEach((row) => {
  row.addEventListener('dblclick', (event) => {
    if (event.target.closest('.actions')) return; // the buttons are not part of the row
    window.location.href = row.dataset.edit;
  });
});
document.addEventListener('keydown', (event) => {
  if (event.key !== 'Escape') return;
  const confirm = document.querySelector('.delete-form:not([hidden])');
  const cancel = document.querySelector('tr.editing a.cancel');
  if (confirm) {
    showConfirm(confirm.closest('tr'), false);
  } else if (cancel) {
    window.location.href = cancel.href;
  }
});

// Dashboard: delete a holding with Ajax, without reloading the page
function showConfirm(row, show) {
  row.querySelector('.delete-form').hidden = !show;
  row.querySelector('.row-links').hidden = show;
}

function showMessage(text, failed) {
  const message = document.getElementById('message');
  message.innerText = text;
  message.className = failed ? 'error' : 'notice';
}

// Puts the new totals in the summary cards and the charts
function updateTotals(totals) {
  document.querySelectorAll('.summary-card, .charts').forEach((box) => {
    const total = totals[box.dataset.currency];
    if (!total || (box.matches('.charts') && total.rows.length === 0)) {
      box.remove();
      return;
    }
    if (box.matches('.summary-card')) {
      box.querySelectorAll('[data-field]').forEach((field) => {
        field.innerText = total[field.dataset.field] || 'No prices yet';
        if (field.dataset.field === 'pnl') {
          field.className = total.gain ? 'gain' : 'loss';
        }
      });
      return;
    }
    const [allocation, profit] = box.querySelectorAll('.bars');
    box.querySelectorAll('li').forEach((li) => {
      const row = total.rows.find((r) => r.ticker === li.dataset.ticker);
      if (!row) {
        li.remove();
      } else if (li.parentElement === allocation) {
        li.querySelector('.bar').style.width = row.share + '%';
        li.lastElementChild.innerText = row.allocation;
      } else if (li.parentElement === profit) {
        li.querySelector('.bar').style.width = row.width + '%';
      }
    });
  });
}

async function deleteHolding(form) {
  const row = form.closest('tr');
  const button = form.querySelector('button');
  button.disabled = true;
  try {
    const response = await fetch('../controllers/delete_holding.php', {
      method: 'POST',
      body: new FormData(form),
    });
    const data = await response.json();
    if (!response.ok) throw new Error(data.message);

    row.remove();
    if (data.holdings === 0) {
      window.location.replace('dashboard.php'); // shows the "No holdings yet" page
      return;
    }
    document.getElementById('visible-count').innerText = data.visible;
    document.getElementById('total-count').innerText = data.inPortfolio;
    updateTotals(data.totals);
    showMessage(data.message, false);

    const url = new URL(window.location.href);
    url.searchParams.delete('delete');
    window.history.replaceState(null, '', url);
  } catch (error) {
    console.error(error);
    button.disabled = false;
    showMessage('The request failed. ' + error.message, true);
  }
}

document.querySelectorAll('.delete-form').forEach((form) => {
  const row = form.closest('tr');
  row.querySelector('.delete-link').addEventListener('click', (event) => {
    event.preventDefault();
    showConfirm(row, true);
  });
  form.querySelector('.cancel').addEventListener('click', (event) => {
    event.preventDefault();
    showConfirm(row, false);
  });
  form.addEventListener('submit', (event) => {
    event.preventDefault();
    deleteHolding(form);
  });
});

// Add page: client-side validation and search suggestions
const form = document.getElementById('add-form');
if (form) {
  const ticker = document.getElementById('ticker');
  const list = document.getElementById('suggestions');
  const hint = document.getElementById('market-hint');
  let timer;
  let items = [];
  let active = -1;

  form.addEventListener('submit', (event) => {
    const errors = {
      ticker: /^[A-Za-z0-9.\-]{1,10}$/.test(ticker.value.trim())
        ? '' : 'Enter a ticker of 1 to 10 letters or numbers.',
      quantity: Number(form.quantity.value) > 0 ? '' : 'Shares must be a number greater than 0.',
      price: Number(form.price.value) > 0 ? '' : 'Price must be a number greater than 0.',
    };
    Object.keys(errors).forEach((name) => {
      document.getElementById(name + '-error').innerText = errors[name];
    });
    if (Object.values(errors).some((message) => message !== '')) {
      event.preventDefault();
    }
  });

  function showMarket() {
    const text = ticker.value.trim();
    if (text === '') {
      hint.innerText = '';
    } else if (/^[0-9]+$/.test(text)) {
      hint.innerText = 'Saudi market (Tadawul), prices in SAR';
    } else {
      hint.innerText = 'US market, prices in USD';
    }
  }

  function close() {
    list.hidden = true;
    active = -1;
  }

  function choose(symbol) {
    ticker.value = symbol;
    showMarket();
    close();
    form.quantity.focus();
  }

  async function search() {
    const query = ticker.value.trim();
    if (query === '') {
      close();
      return;
    }
    try {
      const response = await fetch('../controllers/suggestions.php?q=' + encodeURIComponent(query));
      const data = await response.json();
      if (query !== ticker.value.trim()) return; // the user has typed more since
      items = data.suggestions || [];
      list.innerHTML = '';
      items.forEach((stock) => {
        const li = document.createElement('li');
        const symbol = document.createElement('strong');
        const name = document.createElement('span');
        symbol.textContent = stock.symbol;
        name.textContent = stock.name;
        li.append(symbol, name);
        li.addEventListener('mousedown', (event) => {
          event.preventDefault();
          choose(stock.symbol);
        });
        list.appendChild(li);
      });
      list.hidden = items.length === 0;
      active = -1;
    } catch (error) {
      console.error(error);
      close();
    }
  }

  ticker.addEventListener('input', () => {
    showMarket();
    clearTimeout(timer);
    timer = setTimeout(search, 250);
  });
  ticker.addEventListener('blur', close);

  // Arrow keys move through the list, Enter picks, Escape closes
  ticker.addEventListener('keydown', (event) => {
    if (list.hidden) return;
    if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
      event.preventDefault();
      const step = event.key === 'ArrowDown' ? 1 : -1;
      active = (active + step + items.length) % items.length;
      Array.from(list.children).forEach((li, i) => li.classList.toggle('active', i === active));
    } else if (event.key === 'Enter' && active >= 0) {
      event.preventDefault();
      choose(items[active].symbol);
    } else if (event.key === 'Escape') {
      close();
    }
  });
}
