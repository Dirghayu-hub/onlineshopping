document.addEventListener('DOMContentLoaded', function(){
  // Intercept add-to-cart forms and submit via fetch
  document.querySelectorAll('form[action="add_to_cart.php"]').forEach(function(f){
    f.addEventListener('submit', function(e){
      e.preventDefault();
      var fd = new FormData(f);
      fetch('add_to_cart.php', {method:'POST', body:fd, headers:{'X-Requested-With':'XMLHttpRequest'}, credentials: 'same-origin'})
        .then(r=>r.json())
        .then(data=>{
          if(data && typeof data.count !== 'undefined'){
            var el = document.getElementById('cart-count');
            if(el) el.textContent = data.count;
            if(el){
              el.style.transform = 'scale(1.2)';
              setTimeout(()=>{ el.style.transition='transform 180ms'; el.style.transform='scale(1)'; },180);
            }
          }
        })
        .catch(()=>{ f.submit(); });
    });
  });
});
