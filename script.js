let modalBtns = document.querySelectorAll('[data-target]')
let closeModal = document.querySelectorAll('.close-modal')

modalBtns.forEach(function(btn){
    btn.addEventListener('click', function(){
        document.querySelector(btn.dataset.target).classList.add('modal-active')
    })
})

closeModal.forEach(function(btn){
    btn.addEventListener('click', function(){
        document.querySelector(btn.dataset.target).classList.remove('modal-active')
    })
})

const translations = {

lv: {
    pieteikums: "Izveidot pieteikumu",
    iegadaties: "Iegādāties PRO",
    title1: "Uzticams IT atbalsts",
    text1: "Sniedzam kvalitatīvu IT atbalstu privātpersonām un uzņēmumiem dažādās problēmsituācijās ar datoru, tā perifērijas ierīcēm, programmatūru un internetu gan attālināti, gan dodoties pie klienta klātienē. Iesniedz savu pieteikumu un mēs ar Jums sazināsimies!",
    btn1: "Izveidot pieteikumu",

    title2: "Mūsu piedāvātie <span>pakalpojumi</span>",
    stitle1: "Klientu atbalsts",
    stitle2: "Datoru remonts",
    stitle3: "Programmu izstrāde",
    stitle4: "Sistēmu uzturēšana",

    title3: "Iegādājies <span>PRO</span> plānu!",
    text2: "Izvēloties maksas plānu PRO, mūsu speciālisti ar Jums sazināsies daudz ātrāk nekā tas ir bezmaksas versijā. Turklāt visiem klātienes pakalpojumiem tiks piešķirta 50% atlaide. Izmanto iespēju tikai par 49.99 EUR mēnesī!",
    btn2: "Iegādāties jau tagad!",

    btn3: "Lasīt vairāk",
    title4: "IT nozares <span>aktualitātes</span>",
    allNews: "Visas aktualitātes",

    title5: "Kāpēc izvēlēties mūs?",
    text5: "Mēs nodrošinam ātru, drošu un profesionālu IT atbalstu gan privātpersonām gan uzņēmumiem, piedāvājot individuālu pieeju katram klientam un risinot problēmas iespējami īsākajā laikā.",
    saraksts1: "10+ gadu pieredze IT atbalsta jomā",
    saraksts2: "Ātra un profesionāla reakcija uz jūsu pieteikumiem",
    saraksts3: "Sertificēti un pieredzējuši speciālisti",
    saraksts4: "Garantija visiem veiktajiem darbiem",

    title6: "Mūsu <span>komanda</span>",
    name1: "Jānis Bērziņš",
    position1: "Direktors",
    name2: "Uldis Kļaviņš",
    position2: "Vadošais IT speciālists",
    name3: "Andris Ozoliņš",
    position3: "IT speciālists",
    name4: "Ilze Eglīte",
    position4: "IT speciāliste",
    name5: "Mārtiņš Zariņš",
    position5: "Programmētājs",

    "contact-title": "Sazinies ar mums:",
    btn6: "Nosūtīt ziņu",
    "contact-name": "Jūsu vārds",
    "contact-email": "Jūsu e-pasts",
    "contact-message": "Jūsu ziņa",

    "footer-lang": "Valodas",
    "footer-cont": "Kontakti",
    "footer-social": "Seko mums",
    "footer-copy": "Visas autortiesības aizsargātas — IT darbs © 2026",

    "modal-title": "Izveidot jaunu pieteikumu",
    "label-name": "Vārds",
    "label-surname": "Uzvārds",
    "label-email": "E-pasta adrese",
    "label-phone": "Tālruņa numurs",
    "label-description": "Problēma / veicamā uzdevuma apraksts",
    "submit-ticket": "Nosūtīt pieteikumu",

    "pro-title": "Iegādājies PRO plānu!",
    "pro-benefits-title": "Ieguvumi iegādājoties PRO versiju:",
    "pro-benefit1": "Komunikācija ar klientu dažu minūšu laikā",
    "pro-benefit2": "50% atlaide visiem klātienes pakalpojumiem",
    "pro-benefit3": "Pieteikumu statusa un vēstures aplūkošana",
    "pro-price": "Cena: 49.99 EUR/mēnesī",

    lang1: "Latviski",
    lang2: "Angliski",
    lang3: "Krieviski",

    "ticket-success": "Pieteikums veiksmīgi nosūtīts! Sazināsimies ar jums pavisam drīz!",
    "ticket-error": "Radās kļūda nosūtot pieteikumu! Sazinies ar mums pa tālruni",
    "ticket-empty": "Visi ievadlauki nav aizpildīti",

    "email-send": "Jūsu ziņa ir nosūtita! Sazinamies ar Jums pavisam drīz!",
    "email-error": "Ziņu nevar nosūtīt! Sistemas ir kļuda:",

    "payment-error": "Problēmas ar maksajuma apstrādi",   
    "payment_success": "<h2>Maksājums veiksmigi apstrādāts!</h2> <p>Lai turpmāk iegūtu PRO privīlēģijas, veicot jaunu pieteikumu, izmantojiet šo e-pastu: <b>$customer_email</b></p> <p>Maksajuma reference: <b>$transaction_id</b></p>",
    "payment-empty": "Nav iespējams iegūt maksājuma informāciju",

    iegadatiess: "Iegādāties"
                    
                    
},


en: {
    pieteikums: "Create Ticket",
    iegadaties: "Buy PRO",
    title1: "Reliable IT Support",
    text1: "We provide high-quality IT support for individuals and businesses with computer, software and internet issues both remotely and on-site.",
    btn1: "Create Ticket",

    title2: "Our <span>Services</span>",
    stitle1: "Customer Support",
    stitle2: "Computer Repair",
    stitle3: "Software Development",
    stitle4: "System Maintenance",

    title3: "Get <span>PRO</span> Plan!",
    text2: "With the PRO plan our specialists will contact you much faster. Plus, 50% discount for on-site services. Only 49.99 EUR per month!",
    btn2: "Buy Now!",

    btn3: "Read more",
    title4: "IT industry <span>news</span>",
    allNews: "All news",

    title5: "Why Choose Us?",
    text5: "We provide fast, secure and professional IT support with an individual approach to every client.",
    saraksts1: "10+ years of IT support experience",
    saraksts2: "Fast and professional response",
    saraksts3: "Certified and experienced specialists",
    saraksts4: "Warranty for all completed work",

    title6: "Our <span>Team</span>",
    name1: "Janis Berzins",
    position1: "Director",
    name2: "Uldis Klavins",
    position2: "Lead IT Specialist",
    name3: "Andris Ozolins",
    position3: "IT Specialist",
    name4: "Ilze Eglite",
    position4: "IT Specialist",
    name5: "Martins Zarins",
    position5: "Programmer",

    "contact-title": "Contact Us:",
    btn6: "Send Message",
    "contact-name": "Your Name",
    "contact-email": "Your Email",
    "contact-message": "Your Message",

    "footer-lang": "Languages",
    "footer-cont": "Contacts",
    "footer-social": "Follow Us",
    "footer-copy": "All rights reserved — IT work © 2026",

    "modal-title": "Create New Ticket",
    "label-name": "First Name",
    "label-surname": "Last Name",
    "label-email": "Email Address",
    "label-phone": "Phone Number",
    "label-description": "Problem Description",
    "submit-ticket": "Submit Ticket",

    "pro-title": "Get PRO Plan!",
    "pro-benefits-title": "Benefits of PRO version:",
    "pro-benefit1": "Communication within minutes",
    "pro-benefit2": "50% discount on on-site services",
    "pro-benefit3": "View ticket status and history",
    "pro-price": "Price: 49.99 EUR/month",

    lang1: "Latvia",
    lang2: "English",
    lang3: "Russian",

    "ticket-success": "Ticket submitted successfully! We will contact you soon!",
    "ticket-error": "An error occurred while sending the ticket! Please contact us by phone",
    "ticket-empty": "All fields must be filled",

    "email-send": "Your message has been sent! We will contact you shortly!",
    "email-error": "The message could not be sent! The system encountered an error:",

    "payment-error": "Problems with payment processing",
    "payment_success": "<h2>Payment successfully processed!</h2> <p>To continue to receive PRO privileges when making a new application, use this email: <b>$customer_email</b></p> <p>Payment reference: <b>$transaction_id</b></p>",
    "payment-empty": "Unable to retrieve payment information",
    iegadatiess: "Purchase"
                    
},


ru: {
    pieteikums: "Создать заявку",
    iegadaties: "Купить PRO",
    title1: "Надежная IT поддержка",
    text1: "Мы предоставляем качественную IT поддержку частным лицам и компаниям при проблемах с компьютером, программами и интернетом.",
    btn1: "Создать заявку",

    title2: "Наши <span>услуги</span>",
    stitle1: "Поддержка клиентов",
    stitle2: "Ремонт компьютеров",
    stitle3: "Разработка программ",
    stitle4: "Обслуживание систем",

    title3: "Приобретите <span>PRO</span> план!",
    text2: "С PRO планом специалисты свяжутся с вами быстрее. 50% скидка на выездные услуги. Всего 49.99 EUR в месяц!",
    btn2: "Купить сейчас!",

    btn3: "Читать далее",
    title4: "Новости ИТ <span>индустрии</span>",
    allNews: "Все новости",

    title5: "Почему выбирают нас?",
    text5: "Мы обеспечиваем быструю и профессиональную IT поддержку с индивидуальным подходом.",
    saraksts1: "Более 10 лет опыта",
    saraksts2: "Быстрая и профессиональная реакция",
    saraksts3: "Сертифицированные специалисты",
    saraksts4: "Гарантия на выполненные работы",

    title6: "Наша <span>команда</span>",
    name1: "Янис Берзиньш",
    position1: "Директор",
    name2: "Улдис Клявиньш",
    position2: "Ведущий IT специалист",
    name3: "Андрис Озолиньш",
    position3: "IT специалист",
    name4: "Илзе Эглите",
    position4: "IT специалист",
    name5: "Мартиньш Зариньш",
    position5: "Программист",

    "contact-title": "Свяжитесь с нами:",
    btn6: "Отправить сообщение",
    "contact-name": "Ваше имя",
    "contact-email": "Ваш email",
    "contact-message": "Ваше сообщение",

    "footer-lang": "Языки",
    "footer-cont": "Контакты",
    "footer-social": "Мы в соцсетях",
    "footer-copy": "Все права защищены — IT работа © 2026",

    "modal-title": "Создать новую заявку",
    "label-name": "Имя",
    "label-surname": "Фамилия",
    "label-email": "Email",
    "label-phone": "Номер телефона",
    "label-description": "Описание проблемы",
    "submit-ticket": "Отправить заявку",

    "pro-title": "Приобретите PRO план!",
    "pro-benefits-title": "Преимущества PRO версии:",
    "pro-benefit1": "Связь с клиентом в течение минут",
    "pro-benefit2": "Скидка 50% на выездные услуги",
    "pro-benefit3": "Просмотр статуса и истории заявок",
    "pro-price": "Цена: 49.99 EUR/месяц",

    lang1: "Латышский",
    lang2: "Английский",
    lang3: "Русский",

    "ticket-success": "Заявка успешно отправлена! Мы скоро свяжемся с вами!",
    "ticket-error": "Ошибка при отправке заявки! Свяжитесь с нами по телефону",
    "ticket-empty": "Все поля должны быть заполнены",

    "email-send": "Ваше сообщение отправлено! Мы свяжемся с вами в ближайшее время!",
    "email-error": "Сообщение не может быть отправлено! Система обнаружила ошибку:",

    "payment-error": "Проблемы с обработкой платежа",
    "payment_success": "<h2>Платеж успешно обработан!</h2> <p>Чтобы сохранить привилегии PRO при подаче новой заявки, используйте этот адрес электронной почты: <b>$customer_email</b></p> <p>Номер платежа: <b>$transaction_id</b></p>",
    "payment-empty": "Не удалось получить информацию о платеже",

    iegadatiess: "Купить"
}

};

function setLanguage(lang) {
    document.querySelectorAll('[data-i18n]').forEach(el => {
        const key = el.getAttribute('data-i18n');
        if (!translations[lang][key]) return;
        const icon = el.querySelector("i");
        if (icon) {
            el.innerHTML = icon.outerHTML + " " + translations[lang][key];
        } else {
            el.innerHTML = translations[lang][key];
        }
    });

    document.querySelectorAll('[data-i18n-placeholder]').forEach(el => {
        const key = el.getAttribute('data-i18n-placeholder');
        if (translations[lang][key]) {
            el.placeholder = translations[lang][key];
        }
    });

    document.querySelectorAll('[data-i18n]').forEach(el => {
        if (el.innerHTML.includes('$customer_email')) {
            el.innerHTML = el.innerHTML.replace('$customer_email', paymentData.email);
        }
        if (el.innerHTML.includes('$transaction_id')) {
            el.innerHTML = el.innerHTML.replace('$transaction_id', paymentData.transaction);
        }
    });

    localStorage.setItem("language", lang);
}

document.addEventListener("DOMContentLoaded", function(){
    const savedLang = localStorage.getItem("language") || "lv";
    setLanguage(savedLang);
});


const PER_PAGE = 12;

let filtered = [...allArticles];
let page     = 1;

function fmtDate(str) {
    if (!str || str === '0000-00-00 00:00:00') return null;
    const d = new Date(str);
    return d.toLocaleDateString('lv-LV', { day: '2-digit', month: '2-digit', year: 'numeric' })
           + ' ' + d.toLocaleTimeString('lv-LV', { hour: '2-digit', minute: '2-digit' });
}

function escHtml(str) {
    if (!str) return '';
    return str
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
}

function renderGrid() {
    const grid  = document.getElementById('blogGrid');
    const start = (page - 1) * PER_PAGE;
    const slice = filtered.slice(start, start + PER_PAGE);

    if (filtered.length === 0) {
        grid.innerHTML = `
            <div class="no-results">
                <i class="fa-regular fa-face-sad-tear"></i>
                Neviens raksts neatbilst meklētajam. Mēģiniet citu atslēgvārdu.
            </div>`;
        renderPagination();
        return;
    }

    grid.innerHTML = slice.map(a => `
        <div class="blog-card-item" onclick="openArticle(${a.id})">
            <img src="${escHtml(a.attels)}" alt="${escHtml(a.virsraksts)}" loading="lazy" onerror="this.src='image/placeholder.jpg'">
            <div class="blog-card-body">
                <h3>${escHtml(a.virsraksts)}</h3>
                <p class="excerpt">${escHtml(a.iss_apraksts)}</p>
                <p class="blog-card-meta">
                    <i class="fa-regular fa-user" style="color:#f7921f;margin-right:.3rem;"></i>${escHtml(a.autors)}
                    &nbsp;·&nbsp;
                    <i class="fa-regular fa-calendar" style="color:#f7921f;margin-right:.3rem;"></i>${fmtDate(a.publicets)}
                </p>
            </div>
            <div class="blog-card-footer">
                <button class="btn-read-more" onclick="event.stopPropagation(); openArticle(${a.id})" data-i18n="btn3">
                    Lasīt vairāk <i class="fa fa-arrow-right" style="font-size:.75rem;margin-left:.3rem;"></i>
                </button>
            </div>
        </div>
    `).join('');

    renderPagination();
}

function renderPagination() {
    const total = Math.ceil(filtered.length / PER_PAGE);
    const pag   = document.getElementById('pagination');

    if (total <= 1) { pag.innerHTML = ''; return; }

    let html = `<button class="page-btn" onclick="goPage(${page - 1})" ${page === 1 ? 'disabled' : ''}><i class="fa fa-chevron-left"></i></button>`;

    for (let i = 1; i <= total; i++) {
        if (total > 7 && Math.abs(i - page) > 2 && i !== 1 && i !== total) {
            if (i === 2 || i === total - 1) {
                html += `<span class="page-btn" style="border:none;cursor:default">…</span>`;
            }
            continue;
        }
        html += `<button class="page-btn ${i === page ? 'active' : ''}" onclick="goPage(${i})">${i}</button>`;
    }

    html += `<button class="page-btn" onclick="goPage(${page + 1})" ${page === total ? 'disabled' : ''}><i class="fa fa-chevron-right"></i></button>`;
    pag.innerHTML = html;
}

function goPage(n) {
    const total = Math.ceil(filtered.length / PER_PAGE);
    if (n < 1 || n > total) return;
    page = n;
    renderGrid();
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function applySearch() {
    const q = document.getElementById('searchInput').value.trim().toLowerCase();

    filtered = q
        ? allArticles.filter(a =>
            (a.virsraksts || '').toLowerCase().includes(q) ||
            (a.iss_apraksts || '').toLowerCase().includes(q) ||
            (a.saturs || '').toLowerCase().includes(q)
        )
        : [...allArticles];

    page = 1;
    renderGrid();
}

document.getElementById('searchInput').addEventListener('keydown', function(e) {
    if (e.key === 'Enter') applySearch();
});

function openArticle(id) {
    const a = allArticles.find(x => x.id == id);
    if (!a) return;

    document.getElementById('articleHero').src            = a.attels;
    document.getElementById('articleHero').alt            = a.virsraksts;
    document.getElementById('articleTitle').textContent   = a.virsraksts;
    document.getElementById('articleContent').innerHTML = a.saturs;

    let meta = `
        <span><i class="fa-regular fa-user"></i> ${escHtml(a.autors)}</span>
        <span><i class="fa-regular fa-calendar"></i> Publicēts: ${fmtDate(a.publicets)}</span>`;

    if (a.mainits && a.mainits !== '0000-00-00 00:00:00') {
        meta += `<span><i class="fa-regular fa-pen-to-square"></i> Rediģēts: ${fmtDate(a.mainits)}</span>`;
    }

    document.getElementById('articleMeta').innerHTML = meta;
    document.getElementById('modal-article').classList.add('modal-active');
    document.querySelector('#modal-article .modal-box').scrollTop = 0;
}

renderGrid();