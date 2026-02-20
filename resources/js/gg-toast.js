(function(){
    function toast(msg, type="info"){
        const el=document.createElement("div");
        el.className="gg-panel fixed bottom-6 right-6 px-5 py-3 text-sm z-50";
        el.innerText=msg;
        document.body.appendChild(el);
        setTimeout(()=>el.remove(),4000);
    }
    window.ggToast=toast;
})();
