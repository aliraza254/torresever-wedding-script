const FIFTEEN_DAYS = 15 * 24 * 60 * 60 * 1000;
document.querySelectorAll('.doc-download').forEach(btn => {
  btn.addEventListener('click', function () {

    const docItem = this.closest('.doc-item');
    const doc = docItem.dataset.doc;
    const postIdStr = typeof weddingAjax !== 'undefined' && weddingAjax.post_id ? weddingAjax.post_id : 'default';

    // Mark downloaded ONLY ONCE
    if (!localStorage.getItem(`doc_${postIdStr}_${doc}_downloaded`)) {
      localStorage.setItem(`doc_${postIdStr}_${doc}_downloaded`, Date.now());
    }

    updateDocUI(doc);
  });
});


// FILE UPLOAD → LOCK FOREVER
function updateDocUI(doc) {

  const item = document.querySelector(`[data-doc="${doc}"]`);
  if (!item) return;

  const downloadBtn = item.querySelector('.doc-download');
  const uploadBox = item.querySelector('.doc-upload');
  const status = item.querySelector('.doc-status');
  const timerText = item.querySelector('.timer-text');
  const postIdStr = typeof weddingAjax !== 'undefined' && weddingAjax.post_id ? weddingAjax.post_id : 'default';

  const downloadedAt = localStorage.getItem(`doc_${postIdStr}_${doc}_downloaded`);
  const uploaded = localStorage.getItem(`doc_${postIdStr}_${doc}_uploaded`);

  // ✅ ALREADY UPLOADED
  if (uploaded) {
    if (downloadBtn) downloadBtn.classList.add('hidden');
    if (uploadBox) uploadBox.classList.add('hidden');
    if (status) status.innerHTML = "✅ Document presentat";
    return;
  }

  // Always show both download and upload by default
  if (downloadBtn) downloadBtn.classList.remove('hidden');
  if (uploadBox) uploadBox.classList.remove('hidden');

  // Handle timer if download started
  if (downloadedAt) {
    const remaining = FIFTEEN_DAYS - (Date.now() - downloadedAt);

    // ⛔ TIME EXPIRED
    if (remaining <= 0) {
      if (downloadBtn) downloadBtn.classList.add('hidden');
      if (uploadBox) uploadBox.classList.add('hidden');
      if (status) status.innerHTML = "⛔ El temps de càrrega ha caducat";
      return;
    }

    const daysLeft = Math.ceil(remaining / (1000 * 60 * 60 * 24));
    if (daysLeft > 0 && timerText) {
      timerText.innerText = `⏳ ${daysLeft} dies que queden per pujar`;
    }
  }
}

// Note: File upload AJAX is handled in wedding-backend.js.
// It will set the doc_${doc}_uploaded state in localStorage upon server success.

// ON PAGE LOAD
document.querySelectorAll('.doc-item').forEach(item => {
  const doc = item.dataset.doc;
  updateDocUI(doc);
});
