// public/js/real-machine.js

document.addEventListener('DOMContentLoaded', () => {
  console.log("real-machine.js loaded.");

  const slots      = document.querySelectorAll('.rm-slot');
  const payPanel   = document.getElementById('rm-payment-panel');
  const panelTitle = document.getElementById('rm-panel-title');
  const panelPrice = document.getElementById('rm-panel-price');
  const payBtn     = document.getElementById('rm-pay-btn');
  const removeBtn  = document.getElementById('rm-remove-btn');
  const cashDiv    = document.getElementById('rm-cash-div');
  const cashInput  = document.getElementById('rm-cash-amount');
  const changeInfo = document.getElementById('rm-changeinfo');
  const changeVal  = document.getElementById('rm-changeval');

  let selectedSlot = null;
  let productCost  = 0.00;

  // Radio => show/hide cash input
  payPanel.addEventListener('change', e => {
    if (e.target.name === 'paymethod') {
      if (e.target.value === 'cash') {
        cashDiv.style.display = 'block';
      } else {
        cashDiv.style.display = 'none';
      }
    }
  });

  // Pay button => unlock slot
  payBtn.addEventListener('click', () => {
    if (!selectedSlot) {
      showFlashMessage('error', 'No slot selected to pay for.');
      return;
    }
    const payMethod = payPanel.querySelector('input[name="paymethod"]:checked').value;
    let cost = parseFloat(panelPrice.textContent) || 0;
    let cashGiven = 0;

    if (payMethod === 'cash') {
      cashGiven = parseFloat(cashInput.value) || 0;
      if (cashGiven < cost) {
        showFlashMessage('error', 'Not enough cash!');
        return;
      }
    }

    let change = 0;
    if (payMethod === 'cash' && cashGiven > cost) {
      change = cashGiven - cost;
    }
    if (change > 0) {
      changeVal.textContent = change.toFixed(2);
      changeInfo.style.display = 'block';
      showFlashMessage('success', `Payment successful (cash). Slot unlocked! Change: $${change.toFixed(2)}`);
    } else {
      changeInfo.style.display = 'none';
      showFlashMessage('success', `Payment successful (${payMethod}). Slot unlocked!`);
    }

    // Unlock the slot
    selectedSlot.dataset.status = 'unlocked';
    updateSlotText(selectedSlot, "Unlocked, click to open");
    payPanel.style.display = 'none';
  });

  // Remove => revert slot to locked
  removeBtn.addEventListener('click', () => {
    if (selectedSlot) {
      selectedSlot.dataset.status = 'occupied';
      updateSlotText(selectedSlot, "Slot locked");
      showFlashMessage('success', 'Product selection removed.');
    }
    payPanel.style.display = 'none';
  });

  // Click slot => logic
  slots.forEach(slot => {
    slot.addEventListener('click', () => {
      let stat = slot.dataset.status;
      let productName = slot.dataset.productName || '???';
      let stock = parseInt(slot.dataset.stock || '0', 10);

      if (stat === 'occupied' || stat === 'locked') {
        selectedSlot = slot;
        // Voor demo: cost is $2
        productCost = 2.00; 
        panelPrice.textContent = productCost.toFixed(2);
        panelTitle.textContent = "Pay for " + productName;
        payPanel.style.display = 'block';
        cashInput.value = "";
        changeInfo.style.display = 'none';
      }
      else if (stat === 'unlocked') {
        slot.dataset.status = 'open';
        slot.classList.add('open');
        updateSlotText(slot, "Slot open");
        showFlashMessage('success', 'Slot opened, take your product!');
      }
      else if (stat === 'open') {
        if (stock > 0) {
          let newStock = stock - 1;
          slot.dataset.stock = newStock;

          // Update the slot-stock text
          const stockEl = slot.querySelector('.slot-stock');
          if (stockEl) {
            stockEl.textContent = newStock;
          }

          // Update DB
          updateStockInDb(slot.dataset.slotId, newStock);

          if (newStock <= 0) {
            slot.dataset.status = 'empty';
            updateSlotText(slot, "Slot empty");
            showFlashMessage('warning', `${productName} is now out of stock!`);
          } else {
            slot.dataset.status = 'occupied';
            slot.classList.remove('open');
            updateSlotText(slot, "Slot locked");
            showFlashMessage('info', `You took 1 ${productName}. Slot locked again.`);
          }
        } else {
          showFlashMessage('error', 'No stock left!');
        }
      }
      else if (stat === 'empty') {
        showFlashMessage('error', 'Slot is empty, no product inside.');
      }
    });
  });
});

/** Updatet de tekst in .slot-status */
function updateSlotText(slot, newText) {
  const st = slot.querySelector('.slot-status');
  if (st) {5
    st.textContent = newText;
  }
}

/** Toont een client-side flash message in #rm-flash-message */
function showFlashMessage(type, text) {
  const msgContainer = document.getElementById('rm-flash-message');
  if (!msgContainer) return;

  const div = document.createElement('div');
  div.classList.add('rm-flash', type); // success/error/warning/info
  div.textContent = text;
  msgContainer.appendChild(div);

  // na 4 sec verwijderen
  setTimeout(() => {
    if (div.parentNode) {
      div.parentNode.removeChild(div);
    }
  }, 4000);
}

/** Ajax-call om DB-stock te updaten */
function updateStockInDb(slotId, newStock) {
  fetch(`index.php?url=update-slot-stock`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: new URLSearchParams({ slot_id: slotId, stock: newStock })
  })
  .then(res => {
    if (!res.ok) {
      throw new Error('HTTP error ' + res.status);
    }
    return res.json();
  })
  .then(data => {
    if (data.success) {
      showFlashMessage('success', data.message || 'DB stock updated!');
    } else {
      showFlashMessage('error', data.message || 'Stock update failed on server.');
    }
  })
  .catch(err => {
    showFlashMessage('error', 'Network or server error. ' + err.message);
    console.error(err);
  });
}
