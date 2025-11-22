// Kode JavaScript yang dipindahkan dari index.php
document.addEventListener("DOMContentLoaded", function() {
    var options = {
        strings: ["Murah?", "Berkualitas?", "Terpercaya?"],
        typeSpeed: 50,
        backSpeed: 50,
        loop: true
    };
    var typed = new Typed(".typed", options);
});

    // Inisialisasi AOS
    AOS.init();

    // Form validation
    (function() {
        'use strict';
        window.addEventListener('load', function() {
            var form = document.querySelector('form');
            form.addEventListener('submit', function(event) {
                if (!form.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                }
                form.classList.add('was-validated');
            }, false);
        }, false);
    })();

    // Initialize Bootstrap Datepicker
    $(document).ready(function() {
        $('#rental-date').datepicker({
            format: 'yyyy-mm-dd',  // Set the date format
            startDate: 'today',    // Disallow past dates
            autoclose: true,       // Automatically close after selection
            todayHighlight: true   // Highlight today's date
        });

        $('#return-date').datepicker({
            format: 'yyyy-mm-dd',
            startDate: 'today',
            autoclose: true,
            todayHighlight: true
        });
    });

    function sendWhatsApp(event) {
        event.preventDefault(); // Prevent the default form submission
        const name = document.getElementById('name').value;
        const email = document.getElementById('email').value;
        const phone = document.getElementById('phone').value;
        const domisili = document.getElementById('domisili').value;
        const carType = document.getElementById('car-type').value;
        const serviceType = document.getElementById('service-type').value;
        const rentalDate = document.getElementById('rental-date').value;
        const returnDate = document.getElementById('return-date').value;

        // Construct the WhatsApp message
        const message = `Nama: ${name}\nEmail: ${email}\nTelepon: ${phone}\nDomisili: ${domisili}\nJenis Mobil: ${carType}\nJenis Layanan: ${serviceType}\nTanggal Penyewaan: ${rentalDate}\nTanggal Pengembalian: ${returnDate}`;
        const whatsappUrl = `https://wa.me/6285883595346?text=${encodeURIComponent(message)}`;
        window.open(whatsappUrl, '_blank'); // Open WhatsApp with the message

        // Send data to data_penyewa.php
        const formData = new FormData();
        formData.append('name', name);
        formData.append('email', email);
        formData.append('phone', phone);
        formData.append('domisili', domisili);
        formData.append('carType', carType);
        formData.append('serviceType', serviceType);
        formData.append('rentalDate', rentalDate);
        formData.append('returnDate', returnDate);

        fetch('../admin/data_penyewa.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.text())
        .then(data => {
            console.log('Data saved:', data);
        })
        .catch(error => {
            console.error('Error:', error);
        });
    }

    function toggleTravelPackage() {
        const serviceType = document.getElementById('service-type').value;
        const travelPackageDiv = document.getElementById('travel-package');
        if (serviceType === 'Tour & Travel') {
            travelPackageDiv.style.display = 'block'; // Show travel package selection
        } else {
            travelPackageDiv.style.display = 'none'; // Hide travel package selection
        }
    }

    function toggleBankOptions() {
        const paymentMethod = document.getElementById('payment-method').value;
        const bankOptionsDiv = document.getElementById('bank-options');
        if (paymentMethod === 'transfer') {
            bankOptionsDiv.style.display = 'block'; // Show bank options
        } else {
            bankOptionsDiv.style.display = 'none'; // Hide bank options
        }
    }