
$(document).on("click", ".custom-player-container", function (e) {
    var player_container = $(this);
    var player = player_container.find(".custom-player");
    if (player.prop("paused") == false) {
        player.trigger("pause");
        player_container.removeClass("rotated");
        player_container.addClass("rotated-reverse");

        setTimeout(function () {
            player_container.find('.fas.fa-pause').addClass("d-none");
            player_container.find('.fas.fa-play').removeClass("d-none");
        }, 200);
    } else {
        player.trigger("play");
        player_container.removeClass("rotated-reverse");
        player_container.addClass("rotated");
        setTimeout(function () {
            player_container.find('.fas.fa-pause').removeClass("d-none");
            player_container.find('.fas.fa-play').addClass("d-none");
        }, 200);

    }
})
$('.custom-player').each(function (i, obj) {
    $(this).wrap('<div class="custom-player-container"> </div>');
    var container = $(this).closest(".custom-player-container");
    container.prepend('<span class="fa-stack">' +
        '<i class="fas fa-circle"></i>' +
        '<i class="fas fa-play"></i>' +
        '<i class="fas fa-pause d-none"></i>' +
        '</span>'
    );
});
document.querySelectorAll('.custom-player').forEach(function (el) {
    el.addEventListener("ended", function () {
        var player_container = $(this).closest(".custom-player-container");
        var player = $(this);
        player_container.removeClass("rotated");
        player_container.addClass("rotated-reverse");

        setTimeout(function () {
            player_container.find('.fas.fa-pause').addClass("d-none");
            player_container.find('.fas.fa-play').removeClass("d-none");
        }, 150);

    }, true);
})
}