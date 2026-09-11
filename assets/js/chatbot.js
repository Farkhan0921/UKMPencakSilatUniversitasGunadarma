function toggleChat(){

let chat =
document.getElementById("chatbot");

if(chat.style.display=="block"){

chat.style.display="none";

}else{

chat.style.display="block";

}

}

function sendMessage(){

let input =
document.getElementById("userInput");

let text =
input.value.toLowerCase();

if(text=="") return;

let body =
document.getElementById("chatBody");

body.innerHTML += 
`<div class="user-msg">${text}</div>`;

let reply = "Maaf, saya belum memahami pertanyaan Anda.";

if(
    text.includes("jadwal")||
    text.includes("jam")){

reply =
"Latihan setiap rabu dan sabtu pukul 19.00 WIB.";

}

else if(
    text.includes("daftar")||
    text.includes("ikut latihan")){

reply =
"Silakan buka menu Pendaftaran dan isi formulir.";

}

else if( 
    text.includes("lokasi") || 
    text.includes("tempat") || 
    text.includes("tmpt") || 
    text.includes("dimana") || 
    text.includes("alamat") || 
    text.includes("kampus") || 
    text.includes("latihan dimana") || 
    text.includes("tempat latihan") ){

reply =
"Untuk tempat latihan berada di kampus H Gunadarma.";

}

else if(
    text.includes("biaya")||
    text.includes("pendaftaran")||
    text.includes("bayar")){

reply =
"Pendaftaran anggota gratis tidak di pungut biaya.";

}

else if(
    text.includes("kontak")||
    text.includes("nomor hp")){

reply =
"Hubungi pengurus UKM melalui Instagram.";

}

body.innerHTML +=
`<div class="bot-msg">${reply}</div>`;

input.value="";

body.scrollTop =
body.scrollHeight;

}