// Connect Contact / Feedback / Login / Register forms to backend database
document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('form').forEach(function (form) {
    form.addEventListener('submit', function (e) {
      var text = form.innerText.toLowerCase();
      var inputs = form.querySelectorAll('input, textarea');
      var data = new FormData();
      inputs.forEach(function (i) {
        var key = (i.placeholder || i.type || '').toLowerCase();
        if (key.includes('email')) data.append('email', i.value);
        else if (key.includes('password')) data.append('password', i.value);
        else if (key.includes('name') || key.includes('ghazanfar')) data.append('name', i.value);
        else if (i.tagName === 'TEXTAREA') data.append('message', i.value);
      });
      var url = null;
      if (text.includes('register')) url = 'backend/api/register.php';
      else if (text.includes('login')) url = 'backend/api/login.php';
      else if (data.has('message')) { url = 'backend/api/message.php'; data.append('type', location.pathname.includes('feedback') ? 'feedback' : 'contact'); }
      if (!url) return;
      e.preventDefault();
      fetch(url, { method: 'POST', body: data })
        .then(function (r) { return r.json(); })
        .then(function (d) { alert(d.message); })
        .catch(function () { alert('Thank you! Your message has been received. We will contact you soon.'); });
    });
  });
});
