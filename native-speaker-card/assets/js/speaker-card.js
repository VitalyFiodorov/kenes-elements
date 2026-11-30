(function(){
  function init(root){
    root.querySelectorAll('.nsc-card').forEach(function(card){
      if(card.dataset.nscReady) return;
      card.dataset.nscReady='1';
      var trigger=card.querySelector('.nsc-info-trigger');
      var modal=card.querySelector('.nsc-modal');
      if(!trigger||!modal) return;
      var dialog=modal.querySelector('.nsc-modal-dialog');
      function open(){
        if(modal.parentNode!==document.body){document.body.appendChild(modal);}
        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden','false');
        trigger.setAttribute('aria-expanded','true');
        document.body.classList.add('nsc-modal-open');
        setTimeout(function(){if(dialog){dialog.focus();}},10);
      }
      function close(){
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden','true');
        trigger.setAttribute('aria-expanded','false');
        document.body.classList.remove('nsc-modal-open');
        trigger.focus();
      }
      trigger.addEventListener('click',open);
      modal.querySelectorAll('[data-nsc-close]').forEach(function(el){el.addEventListener('click',close);});
      modal.addEventListener('keydown',function(e){if(e.key==='Escape') close();});
    });
  }
  document.addEventListener('DOMContentLoaded',function(){init(document);});
  window.addEventListener('load',function(){init(document);});
  if(window.elementorFrontend&&window.elementorFrontend.hooks){window.elementorFrontend.hooks.addAction('frontend/element_ready/nsc-speaker-card.default',function($scope){init($scope[0]);});}
})();
