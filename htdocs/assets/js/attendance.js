// assets/js/attendance.js
document.addEventListener('DOMContentLoaded', function(){
  const table = document.getElementById('attendanceTable');
  const presentCountEl = document.getElementById('presentCount');
  const totalOtEl = document.getElementById('totalOt');
  const monthTotalEl = document.getElementById('monthTotal');
  const grandTotalEl = document.getElementById('grandTotal');
  const saveAllBtn = document.getElementById('saveAllBtn');
  const refreshBtn = document.getElementById('refreshBtn');

  // track dirty rows: id -> {status, ot}
  const dirty = new Map();

  // ensure all save buttons are disabled on load
  document.querySelectorAll('.saveBtn').forEach(btn => btn.disabled = true);

  function computeTotal(status, ot) {
    const base = (status === 'P') ? DAILY_SALARY : 0;
    const otPay = (status === 'P') ? Math.floor((ot/2) * 100) : 0;
    return base + otPay;
  }

  function updateSummary() {
    let present = 0, otSum = 0, total = 0;
    const rows = table.querySelectorAll('tbody tr');
    rows.forEach(r => {
      const status = r.querySelector('.status').value;
      const ot = parseInt(r.querySelector('.ot').value || '0', 10);
      const tot = computeTotal(status, ot);
      if (status === 'P') present++;
      otSum += ot;
      total += tot;
      r.querySelector('.total').innerText = '₹' + tot;
    });
    presentCountEl.innerText = present;
    totalOtEl.innerText = otSum;
    monthTotalEl.innerText = total;
    grandTotalEl.innerText = total; // grand total same as month total here (single user)
  }

  // send single row update to server
  async function sendUpdate(id, status, ot, row, showNotification=true) {
    const form = new FormData();
    form.append('id', id);
    form.append('status', status);
    form.append('overtime_hours', ot);
    try {
      const res = await fetch('../api/update_attendance.php', {
        method: 'POST',
        body: form
      });
      
      // Robust error handling for non-JSON responses
      const text = await res.text();
      let data;
      try {
          data = JSON.parse(text);
      } catch (e) {
          console.error('Invalid JSON response:', text);
          throw new Error('Server returned invalid JSON: ' + text.substring(0, 100));
      }

      if (data.success) {
        // mark as saved
        dirty.delete(id);
        row.classList.remove('table-warning'); // Remove highlight after successful save
        // update UI
        const r = data.row;
        row.querySelector('.total').innerText = '₹' + parseInt(r.total_pay || 0, 10);
        // Disable save button
        const saveBtn = row.querySelector('.saveBtn');
        if (saveBtn) { saveBtn.disabled = true; }

        if (showNotification) {
          // small inline feedback
          const originalText = saveBtn.innerText;
          saveBtn.innerText = 'Updated!';
          setTimeout(()=>{ if(saveBtn) saveBtn.innerText = originalText; }, 1200);
          showMessage('Update successful!', 'success');
        }
      } else {
        alert('Save failed: ' + (data.error || 'unknown'));
        showMessage('Save failed: ' + (data.error || 'unknown'), 'error');
      }
    } catch (e) {
      console.error(e);
      alert('Network error while saving. Try again.');
      showMessage('Network error while saving. Try again.', 'error');
    }
    updateSummary();
  }

  // bulk save all dirty rows
  async function sendBulkUpdate(items) {
    const form = new FormData();
    form.append('items', JSON.stringify(items));
    try {
      const res = await fetch('../api/bulk_update.php', {
        method: 'POST',
        body: form
      });
      
      // Robust error handling for non-JSON responses
      const text = await res.text();
      let data;
      try {
          data = JSON.parse(text);
      } catch (e) {
          console.error('Invalid JSON response:', text);
          throw new Error('Server returned invalid JSON: ' + text.substring(0, 100));
      }
      
      if (data.success) {
        // clear dirty and update rows from response
        data.rows.forEach(r => {
          const row = table.querySelector('tr[data-id="' + r.id + '"]');
          if (row) {
            row.querySelector('.total').innerText = '₹' + parseInt(r.total_pay || 0, 10);
            row.classList.remove('table-warning'); // Remove highlight after successful bulk save
            const saveBtn = row.querySelector('.saveBtn');
            
            // Robustly handle the save button state
            if (saveBtn) { 
              saveBtn.disabled = true; // Correctly disable the button as changes are saved
              const originalText = saveBtn.innerText;
              saveBtn.innerText = 'Saved'; 
              setTimeout(() => { 
                if (saveBtn) saveBtn.innerText = 'Save'; // Revert text to 'Save'
              }, 1200); 
            }
            
            // Only remove from dirty map if it exists (robustness)
            dirty.delete(String(r.id));
          }
        });
        showMessage('Bulk update successful!', 'success');
      } else {
        console.error('Bulk save failed response:', data);
        alert('Bulk save failed: ' + (data.error || 'unknown'));
        showMessage('Bulk save failed: ' + (data.error || 'unknown'), 'error');
      }
    } catch (e) {
      console.error('Bulk save network error:', e);
      alert('Network error during bulk save. Check console for details.');
      showMessage('Network error during bulk save.', 'error');
    }
    updateSummary();
  }

  // when user changes status or ot, mark row dirty and optimistic update
  // handle changes in status or overtime dropdowns
  table.addEventListener('change', function(e){
    if (e.target.classList.contains('status') || e.target.classList.contains('ot')) {
      const row = e.target.closest('tr');
      const id = row.getAttribute('data-id');
      const statusSelect = row.querySelector('.status');
      const otSelect = row.querySelector('.ot');

      // Logic to disable/enable overtime based on status
      if (statusSelect.value === 'A') {
        otSelect.value = '0'; // Set overtime to 0 if absent
        otSelect.disabled = true;
      } else {
        otSelect.disabled = false;
      }

      const status = statusSelect.value;
      const ot = parseInt(otSelect.value || '0', 10);

      // mark dirty and enable Save button
      dirty.set(id, {id: id, status: status, overtime_hours: ot});
      row.classList.add('table-warning'); // Highlight the row as dirty
      const saveBtn = row.querySelector('.saveBtn');
      if (saveBtn) { saveBtn.disabled = false; }
      updateSummary();
    }
  });

  // Initial check for overtime accessibility on page load
  document.querySelectorAll('#attendanceTable tbody tr').forEach(row => {
    const statusSelect = row.querySelector('.status');
    const otSelect = row.querySelector('.ot');
    if (statusSelect.value === 'A') {
      otSelect.disabled = true;
    } else {
      otSelect.disabled = false;
    }
  });

  // handle Save button clicks (per-row)
  table.addEventListener('click', function(e){
    if (e.target.classList.contains('saveBtn')) {
      e.preventDefault();
      const row = e.target.closest('tr');
      const id = row.getAttribute('data-id');
      const status = row.querySelector('.status').value;
      const ot = parseInt(row.querySelector('.ot').value || '0', 10);
      e.target.disabled = true;
      sendUpdate(id, status, ot, row);
    }
  });

  // Save All button action
  saveAllBtn.addEventListener('click', function(e){
    e.preventDefault();
    if (dirty.size === 0) { showMessage('No changes to save', 'info'); return; }
    const items = Array.from(dirty.values());
    // disable button while saving
    saveAllBtn.disabled = true;
    saveAllBtn.innerText = 'Saving...';
    sendBulkUpdate(items).then(()=>{ saveAllBtn.disabled = false; saveAllBtn.innerText = 'Save All'; });
  });

  // Refresh button to reload current month data
  refreshBtn.addEventListener('click', function(e){
    e.preventDefault();
    location.reload();
  });

  // initial summary
  updateSummary();
});