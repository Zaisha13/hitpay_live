const msgEl = document.getElementById('message');
const setMsg = (t, color)=>{ msgEl.innerHTML = t; msgEl.style.color = color || '#222'; }

document.getElementById('payButton').addEventListener('click', async () => {
  const amount = Number(document.getElementById('amountInput').value);
  if (!amount || amount < 1) { setMsg('⚠️ Enter an amount (≥ ₱1)', 'crimson'); return; }

  setMsg('⏳ Creating payment request…');

  try {
    const res = await fetch('charge.php', {
      method: 'POST',
      headers: {'Content-Type': 'application/json'},
      body: JSON.stringify({ amount })
    });
    const data = await res.json();
    if (data.status === 'success' && data.checkout_url) {
      setMsg('➡️ Redirecting to HitPay checkout…');
      setTimeout(()=> window.location.href = data.checkout_url, 700);
    } else {
      setMsg('❌ Error: ' + (data.message || 'Unknown'), 'crimson');
      console.error('charge error', data);
    }
  } catch (err) {
    setMsg('❌ Network/server error. Check XAMPP and config.', 'crimson');
    console.error(err);
  }
});
