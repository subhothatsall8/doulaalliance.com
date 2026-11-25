/**
 * The Doula Alliance — Accessible Interactive UI, Booking Logic & Micro-interactions
 * Compliant with WCAG 2.2 AA (ARIA states, keyboard focus, touch targets)
 */

document.addEventListener('DOMContentLoaded', () => {
  // Mobile Navigation Toggle
  const mobileToggle = document.getElementById('mobileToggle');
  const navMenu = document.getElementById('navMenu');

  if (mobileToggle && navMenu) {
    mobileToggle.addEventListener('click', () => {
      const isOpen = navMenu.classList.toggle('open');
      mobileToggle.setAttribute('aria-expanded', isOpen);
    });

    // Close mobile nav on item click
    navMenu.querySelectorAll('a').forEach(link => {
      link.addEventListener('click', () => {
        navMenu.classList.remove('open');
        mobileToggle.setAttribute('aria-expanded', 'false');
      });
    });
  }

  // FAQ Accordion with WCAG ARIA updates
  const faqItems = document.querySelectorAll('.faq-item');
  faqItems.forEach(item => {
    const questionBtn = item.querySelector('.faq-question');
    if (questionBtn) {
      questionBtn.addEventListener('click', () => {
        const isActive = item.classList.contains('active');
        
        // Close other items
        faqItems.forEach(other => {
          other.classList.remove('active');
          const btn = other.querySelector('.faq-question');
          if (btn) btn.setAttribute('aria-expanded', 'false');
        });

        // Toggle current
        if (!isActive) {
          item.classList.add('active');
          questionBtn.setAttribute('aria-expanded', 'true');
        } else {
          questionBtn.setAttribute('aria-expanded', 'false');
        }
      });
    }
  });

  // Dynamic Date Chips & Reservation Logic
  const dateChipsContainer = document.getElementById('dateChipsContainer');
  const timeSlotsContainer = document.getElementById('timeSlotsContainer');
  const selectedDateInput = document.getElementById('bookingDate');
  const selectedTimeInput = document.getElementById('bookingTime');
  const selectedDateDisplay = document.getElementById('summaryDate');
  const selectedTimeDisplay = document.getElementById('summaryTime');
  const bookingForm = document.getElementById('bookingForm');
  const bookingSuccessModal = document.getElementById('bookingSuccess');

  if (dateChipsContainer) {
    const daysOfWeek = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
    const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
    
    const today = new Date();

    for (let i = 1; i <= 14; i++) {
      const targetDate = new Date();
      targetDate.setDate(today.getDate() + i);

      const dayName = daysOfWeek[targetDate.getDay()];
      const dayNum = targetDate.getDate();
      const monthName = months[targetDate.getMonth()];
      const dateIso = targetDate.toISOString().split('T')[0];
      const formatted = `${dayName}, ${monthName} ${dayNum}`;

      const chip = document.createElement('button');
      chip.type = 'button';
      chip.className = 'date-chip' + (i === 1 ? ' selected' : '');
      chip.setAttribute('role', 'radio');
      chip.setAttribute('aria-checked', i === 1 ? 'true' : 'false');
      chip.dataset.date = dateIso;
      chip.dataset.formatted = formatted;
      chip.innerHTML = `
        <div class="chip-day">${dayName}</div>
        <div class="chip-num">${dayNum}</div>
      `;

      if (i === 1) {
        if (selectedDateInput) selectedDateInput.value = dateIso;
        if (selectedDateDisplay) selectedDateDisplay.textContent = formatted;
      }

      chip.addEventListener('click', () => {
        dateChipsContainer.querySelectorAll('.date-chip').forEach(c => {
          c.classList.remove('selected');
          c.setAttribute('aria-checked', 'false');
        });
        chip.classList.add('selected');
        chip.setAttribute('aria-checked', 'true');
        
        if (selectedDateInput) selectedDateInput.value = dateIso;
        if (selectedDateDisplay) selectedDateDisplay.textContent = formatted;
      });

      dateChipsContainer.appendChild(chip);
    }
  }

  // Time Slot Selection
  if (timeSlotsContainer) {
    const slotButtons = timeSlotsContainer.querySelectorAll('.slot-btn');
    slotButtons.forEach(btn => {
      btn.setAttribute('role', 'radio');
      btn.setAttribute('aria-checked', btn.classList.contains('selected') ? 'true' : 'false');

      btn.addEventListener('click', () => {
        slotButtons.forEach(b => {
          b.classList.remove('selected');
          b.setAttribute('aria-checked', 'false');
        });
        btn.classList.add('selected');
        btn.setAttribute('aria-checked', 'true');

        const timeVal = btn.dataset.time || btn.textContent.trim();
        if (selectedTimeInput) selectedTimeInput.value = timeVal;
        if (selectedTimeDisplay) selectedTimeDisplay.textContent = timeVal;
      });
    });
  }

  // Handle Booking Form Submission
  if (bookingForm) {
    bookingForm.addEventListener('submit', (e) => {
      e.preventDefault();
      
      const submitBtn = bookingForm.querySelector('button[type="submit"]');
      const originalHtml = submitBtn.innerHTML;
      submitBtn.disabled = true;
      submitBtn.innerHTML = `
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="animation: spin 1s linear infinite;">
          <circle cx="12" cy="12" r="10" stroke-opacity="0.3"></circle>
          <path d="M12 2a10 10 0 0 1 10 10"></path>
        </svg>
        <span>Reserving Schedule Slot...</span>
      `;

      setTimeout(() => {
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalHtml;
        
        if (bookingSuccessModal) {
          bookingSuccessModal.style.display = 'block';
          bookingSuccessModal.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }
        bookingForm.reset();
      }, 1000);
    });
  }

  // Handle Contact Inquiry Form
  const contactForm = document.getElementById('contactInquiryForm');
  if (contactForm) {
    contactForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const btn = contactForm.querySelector('button[type="submit"]');
      const originalText = btn.innerHTML;
      
      btn.disabled = true;
      btn.innerHTML = '<span>Sending Message...</span>';

      setTimeout(() => {
        btn.disabled = false;
        btn.innerHTML = '<span>✓ Message Sent Successfully!</span>';
        btn.style.backgroundColor = '#2E4119';
        contactForm.reset();
        
        setTimeout(() => {
          btn.innerHTML = originalText;
          btn.style.backgroundColor = '';
        }, 4000);
      }, 900);
    });
  }
});

// Keyframe animation for spinner
const styleSheet = document.createElement("style");
styleSheet.innerText = `
  @keyframes spin { 
    from { transform: rotate(0deg); } 
    to { transform: rotate(360deg); } 
  }
`;
document.head.appendChild(styleSheet);
