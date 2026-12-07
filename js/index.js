
let allItems = [];
let activeFilter = 'all';

const claimModal = document.getElementById('claimModal');
const claimForm = document.getElementById('claimForm');
const claimItemCodeInput = document.getElementById('claimItemCode');
const claimStudentIdInput = document.getElementById('claimStudentId');
const claimFormStatus = document.getElementById('claimFormStatus');
const claimSubmitBtn = document.getElementById('claimSubmitBtn');
const claimCancelBtn = document.getElementById('claimCancelBtn');
const claimSuccessView = document.getElementById('claimSuccessView');
const claimSuccessMessage = document.getElementById('claimSuccessMessage');
const claimDoneBtn = document.getElementById('claimDoneBtn');

function resetClaimModal() {
    claimForm.reset();
    claimForm.hidden = false;
    claimSuccessView.hidden = true;
    claimFormStatus.textContent = '';
    claimSubmitBtn.disabled = false;
    claimSubmitBtn.textContent = 'Claim item';
}

function openClaimModal(itemCode) {
    resetClaimModal();
    claimItemCodeInput.value = itemCode;
    claimModal.showModal();
    claimStudentIdInput.focus();
}

function renderItems() {
    const query = document.getElementById('searchInput').value.trim().toLowerCase();
    const grid = document.getElementById('itemsGrid');

    const filtered = allItems.filter(item => {
        const matchType = activeFilter === 'all' || item.type === activeFilter;
        const matchText = !query ||
        //php fetch all the items then we filter it by the search input with matching title, location and item code
            item.title.toLowerCase().includes(query) ||
            item.location.toLowerCase().includes(query) ||
            item.item_code.toLowerCase().includes(query);
        return matchType && matchText;
    });

    if (filtered.length === 0) {
        grid.innerHTML = '<p class="items-status">No items match your search.</p>';
        return;
    }

    grid.innerHTML = filtered.map(item => {
        const isFound = item.type === 'found';
        const label = isFound ? 'Found' : 'Lost';
        const imgSrc = item.image || 'https://placehold.co/400x200/e5e5e5/999?text=No+Image';

        return `
                    <div class="item-card">
                        <div class="item-card-image">
                            <img src="${imgSrc}" alt="${item.title}">
                            <span class="item-code-badge">Item code: ${item.item_code}</span>
                        </div>
                        <div class="item-card-body">
                            <h3>${item.title}</h3>
                            <div class="item-meta">
                                ${label} location: <span>${item.location}</span><br>
                                ${label} date: <span>${item.date}</span><br>
                                ${label} time: <span>${item.time || 'N/A'}</span>
                            </div>
                            <p class="item-desc">${item.description}</p>
                            <button type="button" class="btn-claim ${isFound ? 'btn-claim-dark' : 'btn-claim-outline'}" data-item-code="${item.item_code}">
                                ${isFound ? 'Claim' : 'Found'}
                            </button>
                        </div>
                    </div>
                `;
    }).join('');
}

// Open claim modal from item card Claim/Found button
document.getElementById('itemsGrid').addEventListener('click', (e) => {
    const btn = e.target.closest('.btn-claim');
    if (!btn) return;
    openClaimModal(btn.dataset.itemCode || ''); //read the data-item-code that in the button
});

claimCancelBtn.addEventListener('click', () => {
    claimModal.close('cancel');
});

claimDoneBtn.addEventListener('click', () => {
    claimModal.close('done');
});

claimModal.addEventListener('close', () => {
    claimModal.returnValue = '';
    resetClaimModal();
});

// close the dialog box when outside of it clicked
if (!('closedBy' in HTMLDialogElement.prototype)) {
    const isOutsideDialog = (e) => {
        const rect = claimModal.getBoundingClientRect();
        return e.clientX < rect.left || e.clientX > rect.right || e.clientY < rect.top || e.clientY > rect.bottom;
    };
    let pressedOutside = false;
    claimModal.addEventListener('pointerdown', (e) => {
        pressedOutside = isOutsideDialog(e);
    });
    claimModal.addEventListener('pointerup', (e) => {
        if (pressedOutside && isOutsideDialog(e)) {
            claimModal.close('dismiss');
        }
    });
}

claimForm.addEventListener('submit', async (e) => {
    e.preventDefault();
    claimFormStatus.textContent = '';

    const payload = {
        item_code: claimItemCodeInput.value.trim(),
        student_id: claimStudentIdInput.value.trim(),
        phone_number: document.getElementById('claimPhone').value.trim(),
        note: document.getElementById('claimNote').value.trim()
    };

    if (!payload.item_code || !payload.student_id || !payload.phone_number || !payload.note) {
        claimFormStatus.textContent = 'Please complete all required fields.';
        return;
    }

    claimSubmitBtn.disabled = true;
    claimSubmitBtn.textContent = 'Submitting...';

    try {
        const res = await fetch('submit_claim.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        });
        const data = await res.json().catch(() => ({}));

        if (!res.ok || !data.success) {
            claimFormStatus.textContent = data.error || 'Unable to submit claim. Please try again.';
            claimSubmitBtn.disabled = false;
            claimSubmitBtn.textContent = 'Claim item';
            return;
        }

        claimForm.hidden = true;
        claimSuccessMessage.textContent = `Your claim for item ${payload.item_code} has been recorded. We will contact you at ${payload.phone_number}.`;
        claimSuccessView.hidden = false;
        claimDoneBtn.focus();
    } catch {
        claimFormStatus.textContent = 'Network error. Please check your connection and try again.';
        claimSubmitBtn.disabled = false;
        claimSubmitBtn.textContent = 'Claim item';
    }
});

// Filter pills
document.querySelectorAll('.filter-tabs button').forEach(btn => {
    btn.addEventListener('click', () => {
        document.querySelector('.filter-tabs button.active').classList.remove('active');
        btn.classList.add('active');
        activeFilter = btn.dataset.filter;
        renderItems();
    });
});

// Live search
document.getElementById('searchInput').addEventListener('input', renderItems);

// Fetch items from PHP
fetch('get_items.php')
    .then(res => res.json())
    .then(data => {
        allItems = data;
        renderItems();
    })
    .catch(() => {
        document.getElementById('itemsGrid').innerHTML =
            '<p class="items-status">Unable to load items.</p>';
    });

