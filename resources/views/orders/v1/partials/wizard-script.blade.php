<script>
(function () {
    const data = window.orderWizard;
    let step = 1;
    let buyers = data.buyers.slice();
    let catalog = data.items.slice();
    const state = {
        buyerId: '',
        lines: [],
        departure: '',
        delivery: '',
        tax: '0',
        deliveryCharge: '0',
        amount: ''
    };

    function round2(value) {
        return Math.round((Number(value) || 0) * 100) / 100;
    }

    function money(value) {
        return round2(value).toFixed(2);
    }

    function round3(value) {
        return Math.round((Number(value) || 0) * 1000) / 1000;
    }

    function qtyText(value) {
        return String(round3(value));
    }

    function esc(value) {
        return String(value == null ? '' : value).replace(/[&<>"']/g, function (char) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[char];
        });
    }

    function pad(value) {
        return String(value).padStart(2, '0');
    }

    function dateInputValue(date) {
        return date.getFullYear() + '-' + pad(date.getMonth() + 1) + '-' + pad(date.getDate()) + 'T' + pad(date.getHours()) + ':' + pad(date.getMinutes());
    }

    function earliestDeparture() {
        const now = new Date();
        const min = new Date(now.getFullYear(), now.getMonth(), now.getDate() + 1, 0, 0, 0, 0);
        if (min.getDay() === 0) {
            min.setDate(min.getDate() + 1);
        }
        return min;
    }

    function parseLocal(value) {
        if (!value) return null;
        const parsed = new Date(value);
        return isNaN(parsed.getTime()) ? null : parsed;
    }

    function isSunday(value) {
        const parsed = parseLocal(value);
        return parsed ? parsed.getDay() === 0 : false;
    }

    function buyerById(id) {
        return buyers.find(function (buyer) { return String(buyer.id) === String(id); }) || null;
    }

    function itemById(id) {
        return catalog.find(function (item) { return String(item.id) === String(id); }) || null;
    }

    function chargeValue(raw) {
        if (raw === '') return null;
        const number = Number(raw);
        return isNaN(number) ? null : round2(number);
    }

    function itemsTotal() {
        return round2(state.lines.reduce(function (sum, line) {
            return sum + round2(line.price * line.quantity);
        }, 0));
    }

    function percentValue(raw) {
        if (raw === '') return null;
        const number = Number(raw);
        if (isNaN(number) || number < 0 || number > 100) return null;
        return round2(number);
    }

    function percentAmount(base, raw) {
        const percent = percentValue(raw);
        if (percent === null) return 0;
        return round2(base * percent / 100);
    }

    function grandTotal() {
        const base = itemsTotal();
        return round2(base + percentAmount(base, state.tax) + percentAmount(base, state.deliveryCharge));
    }

    function settle(total, available, cash) {
        total = round2(Math.max(0, total));
        available = round2(Math.max(0, available));
        cash = round2(Math.max(0, cash || 0));
        const cashApplied = round2(Math.min(cash, total));
        const remainder = round2(total - cashApplied);
        const availableApplied = round2(Math.min(available, remainder));
        const paid = round2(cashApplied + availableApplied);
        const pending = round2(total - paid);
        const extraCash = round2(cash - cashApplied);
        const status = pending <= 0 ? 'paid' : (paid > 0 ? 'partial' : 'unpaid');
        return {
            total: total,
            cash: cash,
            availableApplied: availableApplied,
            paid: paid,
            pending: pending,
            extraCash: extraCash,
            status: status,
            availableAfter: round2(available - availableApplied + extraCash)
        };
    }

    function statusLabel(status) {
        if (status === 'paid') return 'Paid';
        if (status === 'partial') return 'Partial';
        return 'Unpaid';
    }

    function currentSettlement() {
        const buyer = buyerById(state.buyerId);
        const cash = state.amount === '' ? 0 : Number(state.amount);
        return settle(grandTotal(), buyer ? buyer.available_amount : 0, cash);
    }

    function buyerAfter(buyer, bill) {
        const pendingBefore = round2(Number(buyer.pending_amount) || 0);
        const cleared = round2(Math.min(pendingBefore, bill.extraCash || 0));
        return {
            available: round2(bill.availableAfter - cleared),
            paid: round2(Number(buyer.paid_amount) + bill.cash),
            pending: round2(pendingBefore - cleared + bill.pending)
        };
    }

    function fillBuyers(selectedId) {
        const select = document.getElementById('buyerSelect');
        const current = selectedId || select.value;
        select.innerHTML = '<option value="">Select a buyer</option>';
        buyers.filter(function (buyer) {
            return !buyer.status || buyer.status === 'active';
        }).forEach(function (buyer) {
            const option = document.createElement('option');
            option.value = buyer.id;
            option.textContent = buyer.company + ' — available ' + money(buyer.available_amount);
            select.appendChild(option);
        });
        select.value = current || '';
        state.buyerId = select.value;
    }

    function paintBuyer() {
        const buyer = buyerById(state.buyerId);
        const box = document.getElementById('buyerSummary');
        const editButton = document.getElementById('editBuyerButton');
        if (editButton) editButton.disabled = !buyer;
        if (!buyer) {
            box.classList.add('d-none');
            box.innerHTML = '';
            return;
        }
        box.classList.remove('d-none');
        box.innerHTML = '<div class="ord-strong">' + esc(buyer.company) + '</div>'
            + '<div>' + esc(buyer.email) + ' · ' + esc(buyer.number) + '</div>'
            + '<div>' + esc(buyer.contact_person_name) + ' · ' + esc(buyer.contact_person_email) + '</div>'
            + '<div class="ord-muted">Source ' + esc(buyer.source) + '</div>'
            + '<div class="mt-2">Available ' + money(buyer.available_amount) + ' · Paid ' + money(buyer.paid_amount) + ' · Pending ' + money(buyer.pending_amount) + '</div>';
    }

    function lineOverStock(line) {
        return !!(line && line.track_stock && Number(line.quantity) > Number(line.stock) + 0.0001);
    }

    function lineById(id) {
        return state.lines.find(function (line) { return String(line.item_id) === String(id); }) || null;
    }

    function refreshItemsTotal() {
        const total = document.getElementById('orderItemsTotal');
        if (total) total.textContent = money(itemsTotal());
    }

    function itemMeta(item) {
        const stock = item.track_stock ? ('Stock ' + item.stock) : 'Stock not tracked';
        return money(item.price) + ' · ' + item.unit + ' · ' + stock;
    }

    function paintMatches() {
        const query = document.getElementById('itemSearch').value.trim().toLowerCase();
        const box = document.getElementById('itemMatches');
        const selectedIds = state.lines.map(function (line) { return String(line.item_id); });
        const selected = state.lines.map(function (line) {
            return '<div class="ord-item-row' + (lineOverStock(line) ? ' is-over' : '') + '">'
                + '<button type="button" class="ord-item-name" data-toggle="' + line.item_id + '">'
                + '<div class="ord-strong">' + esc(line.name) + '</div>'
                + '<div class="ord-muted">' + esc(itemMeta({ price: line.price, unit: line.unit, stock: line.stock, track_stock: line.track_stock })) + '</div>'
                + '</button>'
                + '<label class="ord-qty">Qty.<input type="number" class="form-control form-control-sm" min="0.001" step="0.001" value="' + qtyText(line.quantity) + '" data-qty="' + line.item_id + '" aria-label="Quantity for ' + esc(line.name) + '"></label>'
                + '<button type="button" class="btn btn-sm btn-light" data-unpick="' + line.item_id + '" aria-label="Remove ' + esc(line.name) + '">&times;</button>'
                + '</div>';
        }).join('');
        const others = catalog.filter(function (item) {
            if (selectedIds.indexOf(String(item.id)) !== -1) return false;
            if (!query) return true;
            return (item.name + ' ' + (item.sku || '')).toLowerCase().indexOf(query) !== -1;
        }).slice(0, 12);
        const available = others.map(function (item) {
            return '<button type="button" class="ord-match" data-toggle="' + item.id + '">'
                + '<div class="ord-strong">' + esc(item.name) + '</div>'
                + '<div class="ord-muted">' + esc(itemMeta(item)) + '</div>'
                + '</button>';
        }).join('');
        if (!selected && !available) {
            box.innerHTML = '<div class="text-muted small">No items match.</div>';
        } else {
            box.innerHTML = selected + available;
        }
        refreshItemsTotal();
    }

    function addLine(item) {
        const error = document.getElementById('lineError');
        if (item.track_stock && Number(item.stock) + 0.0001 < 1) {
            error.textContent = item.name + ' is out of stock.';
            return;
        }
        error.textContent = '';
        state.lines.push({
            item_id: item.id,
            name: item.name,
            unit: item.unit,
            price: Number(item.price),
            quantity: 1,
            stock: item.stock,
            track_stock: !!item.track_stock
        });
        paintMatches();
        paintNav();
    }

    function removeLine(id) {
        state.lines = state.lines.filter(function (line) { return String(line.item_id) !== String(id); });
        document.getElementById('lineError').textContent = '';
        paintMatches();
        paintNav();
    }

    function lineRowsHtml() {
        if (!state.lines.length) {
            return '<div class="text-muted">No items on this order yet.</div>';
        }
        return state.lines.map(function (line) {
            return '<div class="ord-line"><div><div class="ord-strong">' + esc(line.name) + '</div><div class="ord-muted">'
                + qtyText(line.quantity) + ' ' + esc(line.unit) + ' × ' + money(line.price) + '</div></div><div class="ord-strong">'
                + money(line.price * line.quantity) + '</div></div>';
        }).join('') + '<div class="ord-line"><span>Items total</span><span>' + money(itemsTotal()) + '</span></div>'
            + '<div class="ord-line"><span>Tax ' + (percentValue(state.tax) || 0) + '%</span><span>' + money(percentAmount(itemsTotal(), state.tax)) + '</span></div>'
            + '<div class="ord-line"><span>Delivery ' + (percentValue(state.deliveryCharge) || 0) + '%</span><span>' + money(percentAmount(itemsTotal(), state.deliveryCharge)) + '</span></div>'
            + '<div class="ord-line"><span class="ord-strong">Total cost</span><span class="ord-strong">' + money(grandTotal()) + '</span></div>';
    }

    function paintPayment() {
        document.getElementById('paymentItems').innerHTML = lineRowsHtml();
        const buyer = buyerById(state.buyerId);
        const preview = document.getElementById('paymentPreview');
        if (state.amount === '' || !buyer) {
            preview.innerHTML = '<div class="text-muted">Enter the amount received to see the paid status.</div>';
            return;
        }
        const bill = currentSettlement();
        const after = buyerAfter(buyer, bill);
        preview.innerHTML = '<div class="ord-line"><span>Available now</span><span>' + money(buyer.available_amount) + '</span></div>'
            + '<div class="ord-line"><span>From available</span><span>' + money(bill.availableApplied) + '</span></div>'
            + '<div class="ord-line"><span>Paid on this order</span><span>' + money(bill.paid) + '</span></div>'
            + '<div class="ord-line"><span>Still pending</span><span>' + money(bill.pending) + '</span></div>'
            + '<div class="ord-status is-' + bill.status + '">' + statusLabel(bill.status) + '</div>'
            + '<div class="ord-muted mt-2">After this order: available ' + money(after.available) + ' · total paid ' + money(after.paid) + ' · pending ' + money(after.pending) + '</div>';
    }

    function paintReceipt() {
        const buyer = buyerById(state.buyerId);
        const bill = currentSettlement();
        const placer = data.placer;
        document.getElementById('orderReceipt').innerHTML = '<article class="ord-receipt">'
            + '<div class="ord-receipt-brand">Order ticket</div>'
            + '<div class="ord-receipt-no">Review</div>'
            + '<div class="ord-receipt-meta">Ticket number is assigned when you place the order</div>'
            + '<div class="ord-receipt-rule"></div>'
            + '<div class="ord-kicker">Buyer</div>'
            + '<div class="ord-strong">' + esc(buyer ? buyer.company : '') + '</div>'
            + '<div>' + esc(buyer ? buyer.email : '') + ' · ' + esc(buyer ? buyer.number : '') + '</div>'
            + '<div>' + esc(buyer ? buyer.contact_person_name : '') + ' · ' + esc(buyer ? buyer.contact_person_email : '') + '</div>'
            + '<div class="ord-muted">Source ' + esc(buyer ? buyer.source : '') + '</div>'
            + '<div class="ord-receipt-rule"></div><div class="ord-kicker">Items</div>' + lineRowsHtml()
            + '<div class="ord-receipt-rule"></div><div class="ord-kicker">Schedule</div>'
            + '<div>Departure ' + esc(state.departure.replace('T', ' ')) + '</div>'
            + '<div>Delivery ' + esc(state.delivery.replace('T', ' ')) + '</div>'
            + '<div class="ord-receipt-rule"></div><div class="ord-kicker">Payment</div>'
            + '<div class="ord-line"><span>Amount received</span><span>' + money(bill.cash) + '</span></div>'
            + '<div class="ord-line"><span>From available</span><span>' + money(bill.availableApplied) + '</span></div>'
            + '<div class="ord-line"><span>Pending on this order</span><span>' + money(bill.pending) + '</span></div>'
            + '<div class="ord-status is-' + bill.status + '">' + statusLabel(bill.status) + '</div>'
            + (buyer ? '<div class="ord-muted mt-2">After this order: available ' + money(buyerAfter(buyer, bill).available) + ' · total paid ' + money(buyerAfter(buyer, bill).paid) + ' · pending ' + money(buyerAfter(buyer, bill).pending) + '</div>' : '')
            + '<div class="ord-receipt-rule"></div><div class="ord-kicker">Placed by</div>'
            + '<div class="ord-strong">' + esc(placer.workspace_name) + '</div>'
            + '<div>' + esc(placer.workspace_email || '—') + ' · ' + esc(placer.workspace_number || '—') + '</div>'
            + '<div>' + esc(placer.person_name) + ' · ' + esc(placer.person_role || 'member') + '</div>'
            + '<div>' + esc(placer.person_email) + ' · ' + esc(placer.person_number || '—') + '</div>'
            + '</article>';
    }

    function scheduleProblem() {
        const earliest = earliestDeparture();
        const departure = parseLocal(state.departure);
        const delivery = parseLocal(state.delivery);
        if (!departure || !delivery) return 'Enter both the departure and the delivery.';
        if (departure < earliest) return 'Departure must be after today. Sunday is closed, so the next departure is Monday.';
        if (isSunday(state.departure)) return 'Departure cannot be on Sunday.';
        if (delivery < departure) return 'Delivery cannot be earlier than departure.';
        return '';
    }

    function stepProblem() {
        if (step === 1 && !state.buyerId) return 'Select a buyer to continue.';
        if (step === 2 && !state.lines.length) return 'Add at least one item.';
        if (step === 2 && state.lines.some(function (line) {
            return !line.quantity || line.quantity <= 0;
        })) return 'Each item needs a quantity greater than 0.';
        if (step === 2 && state.lines.some(function (line) {
            return line.track_stock && line.quantity > Number(line.stock) + 0.0001;
        })) return 'An item quantity is higher than the stock on hand.';
        if (step === 3) return scheduleProblem();
        if (step === 4 && percentValue(state.tax) === null) return 'Enter a tax percent from 0 to 100.';
        if (step === 4 && percentValue(state.deliveryCharge) === null) return 'Enter a delivery percent from 0 to 100.';
        if (step === 4 && state.amount === '') return 'Enter the amount received. Use 0 if nothing was received.';
        if (step === 4 && (isNaN(Number(state.amount)) || Number(state.amount) < 0)) return 'Amount received cannot be negative.';
        return '';
    }

    function paintNav() {
        document.querySelectorAll('[data-panel]').forEach(function (panel) {
            panel.classList.toggle('d-none', Number(panel.getAttribute('data-panel')) !== step);
        });
        document.querySelectorAll('.ord-step').forEach(function (pill) {
            const number = Number(pill.getAttribute('data-step'));
            pill.classList.toggle('is-current', number === step);
            pill.classList.toggle('is-done', number < step);
        });
        const problem = stepProblem();
        document.getElementById('orderBack').disabled = step === 1;
        document.getElementById('orderNext').disabled = step === 6 || problem !== '';
        document.getElementById('orderNext').classList.toggle('d-none', step === 6);
        document.getElementById('orderStepHint').textContent = problem;
        if (step === 4) paintPayment();
        if (step === 6) paintReceipt();
    }

    function applyDateLimits() {
        const earliest = dateInputValue(earliestDeparture());
        const departure = document.getElementById('departureAt');
        const delivery = document.getElementById('deliveryAt');
        departure.min = earliest;
        delivery.min = state.departure && state.departure > earliest ? state.departure : earliest;
        const hint = document.getElementById('dateHint');
        const minDate = earliestDeparture();
        hint.textContent = 'The first departure is ' + minDate.toLocaleString() + '. Sunday is closed. Delivery cannot be earlier than departure.';
    }

    document.getElementById('buyerSelect').addEventListener('change', function () {
        state.buyerId = this.value;
        paintBuyer();
        paintNav();
    });
    const editBuyerButton = document.getElementById('editBuyerButton');
    if (editBuyerButton) {
        editBuyerButton.addEventListener('click', function () {
            const buyer = buyerById(state.buyerId);
            if (buyer && typeof openBuyerModal === 'function') {
                openBuyerModal(buyer);
            }
        });
    }
    document.getElementById('itemSearch').addEventListener('input', paintMatches);
    document.getElementById('itemMatches').addEventListener('click', function (event) {
        const removeButton = event.target.closest('[data-unpick]');
        if (removeButton) {
            removeLine(removeButton.getAttribute('data-unpick'));
            return;
        }
        if (event.target.closest('.ord-qty')) return;
        const toggle = event.target.closest('[data-toggle]');
        if (!toggle) return;
        const id = toggle.getAttribute('data-toggle');
        if (lineById(id)) {
            removeLine(id);
            return;
        }
        const item = itemById(id);
        if (item) addLine(item);
    });
    document.getElementById('itemMatches').addEventListener('input', function (event) {
        const input = event.target.closest('[data-qty]');
        if (!input) return;
        const line = lineById(input.getAttribute('data-qty'));
        if (!line) return;
        const quantity = round3(input.value);
        line.quantity = quantity;
        const row = input.closest('.ord-item-row');
        if (row) row.classList.toggle('is-over', lineOverStock(line));
        const error = document.getElementById('lineError');
        if (!quantity || quantity <= 0) {
            error.textContent = line.name + ' needs a quantity greater than 0.';
        } else if (line.track_stock && quantity > Number(line.stock) + 0.0001) {
            error.textContent = line.name + ' only has ' + line.stock + ' left.';
        } else {
            error.textContent = '';
        }
        refreshItemsTotal();
        paintNav();
    });
    document.getElementById('departureAt').addEventListener('input', function () {
        state.departure = this.value;
        applyDateLimits();
        paintNav();
    });
    document.getElementById('deliveryAt').addEventListener('input', function () {
        state.delivery = this.value;
        paintNav();
    });
    document.getElementById('orderTax').addEventListener('input', function () {
        state.tax = this.value;
        paintNav();
    });
    document.getElementById('orderDeliveryCharge').addEventListener('input', function () {
        state.deliveryCharge = this.value;
        paintNav();
    });
    document.getElementById('amountReceived').addEventListener('input', function () {
        state.amount = this.value;
        paintNav();
    });
    document.getElementById('orderBack').addEventListener('click', function () {
        if (step > 1) {
            step -= 1;
            paintNav();
        }
    });
    document.getElementById('orderNext').addEventListener('click', function () {
        if (stepProblem() || step >= 6) return;
        step += 1;
        paintNav();
    });
    document.getElementById('placeOrderButton').addEventListener('click', function () {
        const button = this;
        const error = document.getElementById('placeOrderError');
        error.textContent = '';
        button.disabled = true;
        fetch(data.storeUrl, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': data.csrf
            },
            body: JSON.stringify({
                buyer_id: state.buyerId,
                lines: state.lines.map(function (line) {
                    return { item_id: line.item_id, quantity: line.quantity };
                }),
                departure_at: state.departure,
                delivery_at: state.delivery,
                tax: Number(state.tax || 0),
                delivery_charges: Number(state.deliveryCharge || 0),
                amount: Number(state.amount)
            })
        }).then(function (response) {
            return response.json().then(function (body) {
                return { ok: response.ok, body: body };
            });
        }).then(function (result) {
            if (!result.ok) {
                const errors = (result.body && result.body.errors) || {};
                const first = Object.keys(errors)[0];
                error.textContent = (first && errors[first][0]) || (result.body && result.body.message) || 'Could not place the order.';
                button.disabled = false;
                return;
            }
            window.location = result.body.redirect;
        }).catch(function () {
            error.textContent = 'Could not place the order.';
            button.disabled = false;
        });
    });

    window.onItemSaved = function (item) {
        if (!item) return;
        const existing = itemById(item.id);
        if (existing) {
            Object.assign(existing, item);
        } else {
            catalog.push(item);
            catalog.sort(function (a, b) { return a.name.localeCompare(b.name); });
        }
        if (!lineById(item.id)) {
            addLine(item);
        } else {
            paintMatches();
        }
        document.getElementById('itemSearch').value = '';
    };

    window.onBuyerSaved = function (buyer) {
        if (!buyer) return;
        buyer.status = buyer.status || 'active';
        const index = buyers.findIndex(function (row) { return String(row.id) === String(buyer.id); });
        if (index === -1) {
            buyers.push(buyer);
        } else {
            buyers[index] = buyer;
        }
        buyers.sort(function (a, b) { return a.company.localeCompare(b.company); });
        fillBuyers(buyer.id);
        paintBuyer();
        paintNav();
    };

    applyDateLimits();
    fillBuyers('');
    paintBuyer();
    paintMatches();
    paintNav();
})();
</script>
