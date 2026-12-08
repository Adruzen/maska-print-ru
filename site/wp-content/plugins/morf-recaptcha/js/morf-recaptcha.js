var CaptchaCallback = function() {
    var gr_el_parent,hidden;
    var inputs = document.querySelectorAll('.wpcf7 input.wpcf7-form-control,#comment');
    for(var i=0; i<inputs.length; i++){
        var el = inputs[i];
        el.addEventListener('click', function () {
            if(this.id === 'comment'){
                gr_el_parent = this.closest('#commentform');
            }else{
                gr_el_parent = this.closest('.wpcf7');
            }
            hidden = gr_el_parent.querySelector('[name="captcha"]');
            if(!gr_el_parent.dataset.render){
                var el = gr_el_parent.querySelector('.captcha-container');
                gr_el_parent.dataset.render = grecaptcha.render(el, {
                    'sitekey' : morf_site_key,
                    'size': 'invisible'
                });
                grecaptcha.execute(gr_el_parent.dataset.render);
            }
            if(gr_el_parent.dataset.checked === 'reset'){
                grecaptcha.execute(gr_el_parent.dataset.render);
                gr_el_parent.dataset.checked = 'execute';
            }
            if(!gr_el_parent.dataset.checked){
                gr_el_parent.dataset.checked = 'reset';
                gr_el_parent.addEventListener('wpcf7submit',function (e) {
                    gr_el_parent.dataset.checked = 'reset';
                    grecaptcha.reset(gr_el_parent.dataset.render);
                });
            }

        })
    }
};