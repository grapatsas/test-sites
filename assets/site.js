(function(){
  var menuBtn=document.getElementById('menuBtn');
  var nav=document.getElementById('mainNav');

  if(menuBtn && nav){
    menuBtn.setAttribute('aria-expanded','false');

    menuBtn.addEventListener('click',function(){
      var isOpen=nav.classList.toggle('open');
      menuBtn.setAttribute('aria-expanded',isOpen ? 'true' : 'false');
      menuBtn.textContent=isOpen ? '×' : '☰';
      document.body.style.overflow=isOpen ? 'hidden' : '';
    });

    var links=nav.querySelectorAll('a');
    for(var i=0;i<links.length;i++){
      links[i].addEventListener('click',function(){
        nav.classList.remove('open');
        menuBtn.setAttribute('aria-expanded','false');
        menuBtn.textContent='☰';
        document.body.style.overflow='';
      });
    }

    window.addEventListener('resize',function(){
      if(window.innerWidth>1050){
        nav.classList.remove('open');
        menuBtn.setAttribute('aria-expanded','false');
        menuBtn.textContent='☰';
        document.body.style.overflow='';
      }
    });
  }
})();