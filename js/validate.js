document.addEventListener("DOMContentLoaded", function () {

  // --- Order type radio buttons ---
  const dineInRadio = document.querySelector('input[name="orderType"][value="Dine-in"]');
  const takeawayRadio = document.querySelector('input[name="orderType"][value="Takeaway"]');
  const pickupRadio = document.querySelector('input[name="orderType"][value="Pickup"]');
  const deliveryRadio = document.querySelector('input[name="orderType"][value="Delivery"]');

  const tableSection = document.getElementById("tableNumberSection");
  const addressSection = document.getElementById("addressSection");

  const sets = document.querySelectorAll(".set-item");
  const totalPriceEl = document.getElementById("totalPrice");
  const form = document.getElementById("orderForm");

  const prices = {
    A: 12.00,
    B: 14.00,
    C: 16.00,
    D: 17.00
  };

  const deliveryCharge = 5.00;

  function toggleTableField() {
    if (dineInRadio && dineInRadio.checked) {
      tableSection.style.display = "block";
      document.getElementById("table_num").setAttribute("required", "required");
    } else {
      tableSection.style.display = "none";
      document.getElementById("table_num").removeAttribute("required");
    }
  }

  function toggleAddressField() {
    if (deliveryRadio && deliveryRadio.checked) {
      addressSection.style.display = "block";
      document.getElementById("address").setAttribute("required", "required");
    } else {
      addressSection.style.display = "none";
      document.getElementById("address").removeAttribute("required");
    }
  }

  toggleTableField();
  toggleAddressField();

  if (dineInRadio) dineInRadio.addEventListener("change", () => {
    toggleTableField();
    toggleAddressField();
    updateTotal();
  });
  if (takeawayRadio) takeawayRadio.addEventListener("change", () => {
    toggleTableField();
    toggleAddressField();
    updateTotal();
  });
  if (pickupRadio) pickupRadio.addEventListener("change", () => {
    toggleTableField();
    toggleAddressField();
    updateTotal();
  });
  if (deliveryRadio) deliveryRadio.addEventListener("change", () => {
    toggleTableField();
    toggleAddressField();
    updateTotal();
  });

  function updateTotal() {
    let total = 0;
    sets.forEach(set => {
      const setId = set.dataset.setid;
      const qty = parseInt(set.querySelector(".quantity").textContent);
      total += qty * prices[setId];
    });

    if (deliveryRadio && deliveryRadio.checked) {
      total += deliveryCharge;
    }

    totalPriceEl.textContent = "Total: RM " + total.toFixed(2);
    document.getElementById("totalPriceInput").value = total.toFixed(2);
  }

  sets.forEach(set => {
    const minusBtn = set.querySelector(".minus-btn");
    const plusBtn = set.querySelector(".plus-btn");
    const qtySpan = set.querySelector(".quantity");

    minusBtn.addEventListener("click", () => {
      let currentQty = parseInt(qtySpan.textContent);
      if (currentQty > 0) {
        qtySpan.textContent = currentQty - 1;
        updateTotal();
      }
    });

    plusBtn.addEventListener("click", () => {
      let currentQty = parseInt(qtySpan.textContent);
      qtySpan.textContent = currentQty + 1;
      updateTotal();
    });
  });

  form.addEventListener("submit", function (e) {
    e.preventDefault();

    const name = document.getElementById("name").value.trim();
    const contact = document.getElementById("contact").value.trim();
    const orderTypeChecked = form.querySelector("input[name='orderType']:checked");

    const contactRegex = /^[0-9]{10}$/;

    if (name === "" || contact === "" || !orderTypeChecked) {
      alert("Please fill in all required fields.");
      return;
    }

    if (!contactRegex.test(contact)) {
      alert("Please enter a valid 10-digit contact number (digits only).");
      document.getElementById("contact").focus();
      return;
    }

    if (deliveryRadio && deliveryRadio.checked) {
      const address = document.getElementById("address").value.trim();
      if (address === "") {
        alert("Please enter delivery address.");
        document.getElementById("address").focus();
        return;
      }
    }

    if (dineInRadio && dineInRadio.checked) {
      const tableNum = document.getElementById("table_num").value.trim();
      if (tableNum === "") {
        alert("Please enter table number.");
        document.getElementById("table_num").focus();
        return;
      }
    }

    const existing = form.querySelectorAll("input[name^='qty_']");
    existing.forEach(i => i.remove());

    let hasOrder = false;
    sets.forEach(set => {
      const setId = set.dataset.setid;
      const qty = parseInt(set.querySelector(".quantity").textContent);
      if (qty > 0) {
        hasOrder = true;
        const input = document.createElement("input");
        input.type = "hidden";
        input.name = "qty_" + setId;
        input.value = qty;
        form.appendChild(input);
      }
    });

    if (!hasOrder) {
      alert("Please select at least one set to order.");
      return;
    }

    const confirmOrder = confirm("Are you sure you want to submit this order?");
    if (confirmOrder) {
      form.submit();
    }
  });
});