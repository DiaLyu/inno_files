// region AT_MOBILE_MENU
let AT_MOBILE_MENU = {};

document.addEventListener("DOMContentLoaded", function () {
    //Строгий режим
    "use strict";

    //app object map
    var app = {
        event: {},
        tools: {},
        check: {},
        process: {},
        elements: {
            hamb: document.querySelector('.hamburger--menu-box'),
            menu: document.querySelector('.header--fixed-menu'),
            closeButton: document.querySelector('.js--vertical-menu-close'),
            background: document.querySelector('.menu--background'),
            arrowClose: document.querySelector('.js--menu-close'),
        },
        vars: {
            //Classes
            scroll: 'js--scroll',
            hidden: '--hidden',

        },
    }

    //PROCESS SECTION
    // region app.process.click -- Общая функция проверки кликов
    app.process.click = function(e){
        var el = e.target

        //Клик по стрелочке в родительском пункту меню
        if(el.closest('.svg--menu-arrow')){
            e.preventDefault();
            e.stopPropagation();

            var li = el.closest('li');
            if(!!li){
                if(li.classList.contains('opened')){
                    el.closest('li').classList.remove('opened');
                    el.closest('ul').classList.remove('clicked');
                }else {
                    li.classList.add('opened');
                    el.closest('ul').classList.add('clicked');
                }
            }

            return
        }

        //Клик в целом по родительскому меню
        if(el.closest('.is--parent')){
            /*var target = el.closest('.is--parent'),
                li = el.closest('li');

            if(!li.classList.contains('opened') && li.classList.contains('is--parent')){
                e.preventDefault();
                el.closest('li').classList.add('opened');
                el.closest('ul').classList.add('clicked');
            }*/
        }
    };
    // endregion

    //CHECK SECTION
    // region app.check.mobile -- Определяем телефон
    app.check.mobile = function(){
        let check = false;
        (function(a){if(/(android|bb\d+|meego).+mobile|avantgo|bada\/|blackberry|blazer|compal|elaine|fennec|hiptop|iemobile|ip(hone|od)|iris|kindle|lge |maemo|midp|mmp|mobile.+firefox|netfront|opera m(ob|in)i|palm( os)?|phone|p(ixi|re)\/|plucker|pocket|psp|series(4|6)0|symbian|treo|up\.(browser|link)|vodafone|wap|windows ce|xda|xiino/i.test(a)||/1207|6310|6590|3gso|4thp|50[1-6]i|770s|802s|a wa|abac|ac(er|oo|s\-)|ai(ko|rn)|al(av|ca|co)|amoi|an(ex|ny|yw)|aptu|ar(ch|go)|as(te|us)|attw|au(di|\-m|r |s )|avan|be(ck|ll|nq)|bi(lb|rd)|bl(ac|az)|br(e|v)w|bumb|bw\-(n|u)|c55\/|capi|ccwa|cdm\-|cell|chtm|cldc|cmd\-|co(mp|nd)|craw|da(it|ll|ng)|dbte|dc\-s|devi|dica|dmob|do(c|p)o|ds(12|\-d)|el(49|ai)|em(l2|ul)|er(ic|k0)|esl8|ez([4-7]0|os|wa|ze)|fetc|fly(\-|_)|g1 u|g560|gene|gf\-5|g\-mo|go(\.w|od)|gr(ad|un)|haie|hcit|hd\-(m|p|t)|hei\-|hi(pt|ta)|hp( i|ip)|hs\-c|ht(c(\-| |_|a|g|p|s|t)|tp)|hu(aw|tc)|i\-(20|go|ma)|i230|iac( |\-|\/)|ibro|idea|ig01|ikom|im1k|inno|ipaq|iris|ja(t|v)a|jbro|jemu|jigs|kddi|keji|kgt( |\/)|klon|kpt |kwc\-|kyo(c|k)|le(no|xi)|lg( g|\/(k|l|u)|50|54|\-[a-w])|libw|lynx|m1\-w|m3ga|m50\/|ma(te|ui|xo)|mc(01|21|ca)|m\-cr|me(rc|ri)|mi(o8|oa|ts)|mmef|mo(01|02|bi|de|do|t(\-| |o|v)|zz)|mt(50|p1|v )|mwbp|mywa|n10[0-2]|n20[2-3]|n30(0|2)|n50(0|2|5)|n7(0(0|1)|10)|ne((c|m)\-|on|tf|wf|wg|wt)|nok(6|i)|nzph|o2im|op(ti|wv)|oran|owg1|p800|pan(a|d|t)|pdxg|pg(13|\-([1-8]|c))|phil|pire|pl(ay|uc)|pn\-2|po(ck|rt|se)|prox|psio|pt\-g|qa\-a|qc(07|12|21|32|60|\-[2-7]|i\-)|qtek|r380|r600|raks|rim9|ro(ve|zo)|s55\/|sa(ge|ma|mm|ms|ny|va)|sc(01|h\-|oo|p\-)|sdk\/|se(c(\-|0|1)|47|mc|nd|ri)|sgh\-|shar|sie(\-|m)|sk\-0|sl(45|id)|sm(al|ar|b3|it|t5)|so(ft|ny)|sp(01|h\-|v\-|v )|sy(01|mb)|t2(18|50)|t6(00|10|18)|ta(gt|lk)|tcl\-|tdg\-|tel(i|m)|tim\-|t\-mo|to(pl|sh)|ts(70|m\-|m3|m5)|tx\-9|up(\.b|g1|si)|utst|v400|v750|veri|vi(rg|te)|vk(40|5[0-3]|\-v)|vm40|voda|vulc|vx(52|53|60|61|70|80|81|83|85|98)|w3c(\-| )|webc|whit|wi(g |nc|nw)|wmlb|wonu|x700|yas\-|your|zeto|zte\-/i.test(a.substr(0,4))) check = true;})(navigator.userAgent||navigator.vendor||window.opera);
        return check;
    };
    // endregion
    // region app.check.MAT -- Определяем телефон и планшет
    app.check.MAT = function(){
        let check = false;
        (function(a){if(/(android|bb\d+|meego).+mobile|avantgo|bada\/|blackberry|blazer|compal|elaine|fennec|hiptop|iemobile|ip(hone|od)|iris|kindle|lge |maemo|midp|mmp|mobile.+firefox|netfront|opera m(ob|in)i|palm( os)?|phone|p(ixi|re)\/|plucker|pocket|psp|series(4|6)0|symbian|treo|up\.(browser|link)|vodafone|wap|windows ce|xda|xiino|android|ipad|playbook|silk/i.test(a)||/1207|6310|6590|3gso|4thp|50[1-6]i|770s|802s|a wa|abac|ac(er|oo|s\-)|ai(ko|rn)|al(av|ca|co)|amoi|an(ex|ny|yw)|aptu|ar(ch|go)|as(te|us)|attw|au(di|\-m|r |s )|avan|be(ck|ll|nq)|bi(lb|rd)|bl(ac|az)|br(e|v)w|bumb|bw\-(n|u)|c55\/|capi|ccwa|cdm\-|cell|chtm|cldc|cmd\-|co(mp|nd)|craw|da(it|ll|ng)|dbte|dc\-s|devi|dica|dmob|do(c|p)o|ds(12|\-d)|el(49|ai)|em(l2|ul)|er(ic|k0)|esl8|ez([4-7]0|os|wa|ze)|fetc|fly(\-|_)|g1 u|g560|gene|gf\-5|g\-mo|go(\.w|od)|gr(ad|un)|haie|hcit|hd\-(m|p|t)|hei\-|hi(pt|ta)|hp( i|ip)|hs\-c|ht(c(\-| |_|a|g|p|s|t)|tp)|hu(aw|tc)|i\-(20|go|ma)|i230|iac( |\-|\/)|ibro|idea|ig01|ikom|im1k|inno|ipaq|iris|ja(t|v)a|jbro|jemu|jigs|kddi|keji|kgt( |\/)|klon|kpt |kwc\-|kyo(c|k)|le(no|xi)|lg( g|\/(k|l|u)|50|54|\-[a-w])|libw|lynx|m1\-w|m3ga|m50\/|ma(te|ui|xo)|mc(01|21|ca)|m\-cr|me(rc|ri)|mi(o8|oa|ts)|mmef|mo(01|02|bi|de|do|t(\-| |o|v)|zz)|mt(50|p1|v )|mwbp|mywa|n10[0-2]|n20[2-3]|n30(0|2)|n50(0|2|5)|n7(0(0|1)|10)|ne((c|m)\-|on|tf|wf|wg|wt)|nok(6|i)|nzph|o2im|op(ti|wv)|oran|owg1|p800|pan(a|d|t)|pdxg|pg(13|\-([1-8]|c))|phil|pire|pl(ay|uc)|pn\-2|po(ck|rt|se)|prox|psio|pt\-g|qa\-a|qc(07|12|21|32|60|\-[2-7]|i\-)|qtek|r380|r600|raks|rim9|ro(ve|zo)|s55\/|sa(ge|ma|mm|ms|ny|va)|sc(01|h\-|oo|p\-)|sdk\/|se(c(\-|0|1)|47|mc|nd|ri)|sgh\-|shar|sie(\-|m)|sk\-0|sl(45|id)|sm(al|ar|b3|it|t5)|so(ft|ny)|sp(01|h\-|v\-|v )|sy(01|mb)|t2(18|50)|t6(00|10|18)|ta(gt|lk)|tcl\-|tdg\-|tel(i|m)|tim\-|t\-mo|to(pl|sh)|ts(70|m\-|m3|m5)|tx\-9|up(\.b|g1|si)|utst|v400|v750|veri|vi(rg|te)|vk(40|5[0-3]|\-v)|vm40|voda|vulc|vx(52|53|60|61|70|80|81|83|85|98)|w3c(\-| )|webc|whit|wi(g |nc|nw)|wmlb|wonu|x700|yas\-|your|zeto|zte\-/i.test(a.substr(0,4))) check = true;})(navigator.userAgent||navigator.vendor||window.opera);
        return check;
    };
    // endregion
    // region app.check.isIOS -- Определяем IOS
    app.check.isIOS = function(){
        return [
                'iPad Simulator',
                'iPhone Simulator',
                'iPod Simulator',
                'iPad',
                'iPhone',
                'iPod'
            ].includes(navigator.platform)
            // iPad on iOS 13 detection
            || (navigator.userAgent.includes("Mac") && "ontouchend" in document)
    };
    // endregion

    //EVENTS SECTION
    // region app.event.click -- click
    app.event.click = (e) => app.process.click(e)
    // endregion

    //TOOLS SECTION
    // region app.tools.hamb -- Клик по гамбургеру
    app.tools.hamb = (e) => {
        e.preventDefault();

        if(app.elements.hamb.classList.contains('animate')){
            app.tools.close()
        }else{
            app.tools.setHeight();

            app.tools.open(e.target)
        }
    }
    // endregion
    // region app.tools.open -- Открываем меню
    app.tools.open = (menu) => {
        //sessionStorage.setItem('scrollPosition', window.pageYOffset);
        document.querySelector('.header--mobile-buttons').classList.add('opened')

        app.elements.hamb.classList.add('open')
        //document.body.setAttribute('style', 'height: 100%;width: 100%;position: fixed;overflow: hidden;');

        app.tools.disableScroll()
    }
    // endregion
    // region app.tools.close -- Закрываем меню
    app.tools.close = () => {
        document.querySelector('.header--mobile-buttons').classList.remove('opened')
        app.elements.hamb.classList.remove('open')
        app.elements.hamb.classList.remove('animate')

        app.tools.enableScroll()

        //document.querySelector('html').removeAttribute('style');
        //document.body.removeAttribute('style');
        //window.scrollTo(0, sessionStorage.getItem('scrollPosition')|0);
        //document.querySelector('.header--fixed-menu').scrollTo(0, 0);
    }
    // endregion
    // region app.tools.enableScroll -- Активируем скролл
    app.tools.enableScroll = () => {
        document.querySelector('html').removeAttribute('style');

        document.body.removeAttribute('style');
    }
    // endregion
    // region app.tools.disableScroll -- Деактивируем скролл
    app.tools.disableScroll = () => {
        document.querySelector('html').style.height = window.innerHeight + 'px';

        //var scrollPosition = window.pageYOffset;
        //sessionStorage.setItem('scrollPosition', scrollPosition)

        //document.body.setAttribute('style', 'height: ' + window.innerHeight + 'px;width: 100%;position: fixed;overflow: hidden;');
        document.body.setAttribute('style', 'overflow: hidden;');
    }
    // endregion
    // region app.tools.setHeight -- Просчитываем высоту на javascript
    app.tools.setHeight = () => {
        //document.querySelector('body').style.height = window.innerHeight + 'px';
        //document.querySelector('html').style.height = window.innerHeight + 'px';

        //document.querySelector('.header--fixed-menu').setAttribute('style', 'height:' + (window.innerHeight - 70) + 'px;padding-bottom:70px');
        //document.querySelector('.menu--background').style.height = window.innerHeight + 70 +'px';
    }
    // endregion

    //write to global var
    AT_MOBILE_MENU = app;

    app.elements.hamb.addEventListener('click', app.tools.hamb);
    app.elements.closeButton.addEventListener('click', app.tools.close);
    app.elements.background.addEventListener('click', app.tools.close);
    app.elements.arrowClose.addEventListener('click', app.tools.close);

    //Отслеживаем системные события
    document.addEventListener('click', app.event.click);
});
// endregion

