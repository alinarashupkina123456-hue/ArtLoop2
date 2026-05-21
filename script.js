// Вибираємо елементи

const burger = document.querySelector('.burger');

const nav = document.querySelector('.nav-links'); // меню для мобільної версії



if (burger && nav) {

    burger.addEventListener('click', () => {

        nav.classList.toggle('nav-active');

        burger.classList.toggle('toggle');

    });



    const navLinks = document.querySelectorAll('.nav-links a');

    navLinks.forEach(link => {

        link.addEventListener('click', () => {

            if (nav.classList.contains('nav-active')) {

                nav.classList.remove('nav-active');

                burger.classList.remove('toggle');

            }

        });

    });

}



const contactForm = document.querySelector('#contact-form'); // ID вашої форми



if (contactForm) {

    contactForm.addEventListener('submit', function(event) {

        let hasError = false;

        // Знаходимо всі текстові поля та email у формі

        const inputs = contactForm.querySelectorAll('input[required], textarea[required]');



        inputs.forEach(input => {

            // Скидаємо попередню помилку

            input.classList.remove('error-input');



            if (input.value.trim() === "") {

                input.classList.add('error-input');

                hasError = true;

            }

        });



        if (hasError) {

            event.preventDefault(); // Зупиняємо відправку форми

            alert("Будь ласка, заповніть всі обов'язкові поля!");

        } else {

            alert("Форму успішно відправлено!");

        }

    });

} 