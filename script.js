window.onload = function() {
    setTimeout(function() {
        document.getElementById("splash").style.display = "none";
        document.getElementById("login").classList.remove("hidden");
    }, 4000); // splash tampil 4 detik
};
