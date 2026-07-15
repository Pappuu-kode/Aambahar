/* ============================================
   AAM BAHAR — FAQ Accordion
   ============================================ */

(function () {
  'use strict';

  const faqList = document.getElementById('faqList');
  if (!faqList) return;

  const items = faqList.querySelectorAll('.faq-item');

  items.forEach(item => {
    const question = item.querySelector('.faq-question');
    const answer = item.querySelector('.faq-answer');

    question.addEventListener('click', () => {
      const isActive = item.classList.contains('active');

      // Close all other items
      items.forEach(otherItem => {
        if (otherItem !== item) {
          otherItem.classList.remove('active');
          otherItem.querySelector('.faq-question').setAttribute('aria-expanded', 'false');
        }
      });

      // Toggle current
      item.classList.toggle('active');
      question.setAttribute('aria-expanded', !isActive);
    });
  });

  // Auto-open first FAQ
  if (items.length > 0) {
    items[0].classList.add('active');
    items[0].querySelector('.faq-question').setAttribute('aria-expanded', 'true');
  }

})();