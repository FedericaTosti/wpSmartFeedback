(function ($) {
  "use strict";
  $(document).ready(function () {
    var entriesLoaded = false;

    function escapeHtml(str) {
      return String(str).replace(/[&"'<>]/g, function (s) {
        return {
          "&": "&amp;",
          '"': "&quot;",
          "'": "&#39;",
          "<": "&lt;",
          ">": "&gt;",
        }[s];
      });
    }
    /**
     * Converte i caratteri di nuova linea in tag <br/> per la visualizzazione HTML.
     *
     * @param {string} str - La stringa da convertire.
     * @return {string} La stringa con i caratteri di nuova linea convertiti in <br/>.
     */
    function nl2br(str) {
      return String(str).replace(/\n/g, "<br/>");
    }

    /**
     * Renderizza la lista dei messaggi feedback con impaginazione.
     *
     * @param {Array} rows - Array di oggetti messaggio.
     * @param {number} page - Pagina corrente.
     * @param {number} total_pages - Numero totale di pagine.
     */
    function renderList(rows, page, total_pages) {
      var html = '<ul class="wpsmartfeedback-list">';
      for (var i = 0; i < rows.length; i++) {
        var item = rows[i];
        html += '<li class="wpsmartfeedback-entry" data-id="' + item.id + '">';
        html +=
          "<strong>" +
          escapeHtml(item.first_name) +
          " " +
          escapeHtml(item.last_name) +
          "</strong> — " +
          escapeHtml(item.subject);
        html +=
          ' <span class="wpsmartfeedback-email">(' +
          escapeHtml(item.email) +
          ")</span>";
        html += "</li>";
        html +=
          '<div class="wpsmart-message-details" data-id="' +
          item.id +
          '" style="display:none;"></div>';
      }
      html += "</ul>";
      // impaginazione
      if (total_pages && total_pages > 1) {
        html += '<div class="wpsmartfeedback-pages">';
        for (var p = 1; p <= total_pages; p++) {
          if (p === page)
            html +=
              '<span class="wpsmartfeedback-page current">' + p + "</span> ";
          else
            html +=
              '<a href="#" class="wpsmartfeedback-page-link" data-page="' +
              p +
              '">' +
              p +
              "</a> ";
        }
        html += "</div>";
      }
      $("#wpsmartfeedback-list").html(html);
    }

    /**
     * Carica le voci dei messaggi via AJAX per una pagina specifica.
     *
     * @param {number} page - La pagina da caricare (default 1).
     */
    function loadEntries(page) {
      page = page || 1;
      $.get(
        wpSmartFeedbackList.ajax_url,
        {
          action: "wpsmartfeedback_fetch",
          nonce: wpSmartFeedbackList.nonce,
          page: page,
        },
        function (resp) {
          if (resp && resp.success && resp.data && resp.data.rows) {
            renderList(resp.data.rows, resp.data.page, resp.data.total_pages);
            entriesLoaded = true;
            $("#wpsmartfeedback-load").addClass("open");
          } else {
            alert("Unable to load entries.");
          }
        }
      );
    }

    /**
     * Gestisce il click sul pulsante load entries: chiude la lista e chiude tutti i messaggi aperti.
     *
     * @param {Event} e - L'evento click.
     */
    $(document).on("click", "#wpsmartfeedback-load", function (e) {
      e.preventDefault();
      var $list = $("#wpsmartfeedback-list");
      if ($list.is(":visible") && entriesLoaded) {
        $list.slideUp();
        $(this).removeClass("open");
        // Chiudi tutti i messaggi aperti
        $(".wpsmart-message-details").slideUp();
        $(".wpsmartfeedback-entry").removeClass("open");
        return;
      }
      if (!entriesLoaded) {
        loadEntries(1);
        $("#wpsmartfeedback-list").slideDown();
      } else {
        $list.slideDown();
        $(this).addClass("open");
      }
    });

    /**
     * Gestisce il click su una voce della lista: chiude eventuali altri messaggi aperti e apre/chiude il messaggio selezionato.
     *
     * @param {Event} e - L'evento click.
     */
    $(document).on("click", ".wpsmartfeedback-entry", function (e) {
      e.preventDefault();
      var id = $(this).data("id");
      if (!id) return;
      var $details = $('.wpsmart-message-details[data-id="' + id + '"]');
      // Chiudi tutti gli altri messaggi aperti
      $(".wpsmart-message-details").not($details).slideUp();
      $(".wpsmartfeedback-entry").not(this).removeClass("open");
      if ($details.length && $details.is(":visible")) {
        $details.slideUp();
        $(this).removeClass("open");
        return;
      }
      // se i dettagli esistono ma sono nascosti, mostrali
      if ($details.length && $details.html().trim().length > 0) {
        $details.slideDown();
        $(this).addClass("open");
        return;
      }
      // fetch detail via ajax
      $.get(
        wpSmartFeedbackList.ajax_url,
        {
          action: "wpsmartfeedback_detail",
          nonce: wpSmartFeedbackList.nonce,
          id: id,
        },
        function (resp) {
          if (resp && resp.success && resp.data && resp.data.row) {
            var row = resp.data.row;
            var html =
              "<p><strong>First Name:</strong> " +
              escapeHtml(row.first_name) +
              "</p>";
            html +=
              "<p><strong>Last Name:</strong> " +
              escapeHtml(row.last_name) +
              "</p>";
            html +=
              "<p><strong>Email:</strong> " + escapeHtml(row.email) + "</p>";
            html +=
              "<p><strong>Subject:</strong> " +
              escapeHtml(row.subject) +
              "</p>";
            html +=
              "<p><strong>Message:</strong><br/>" +
              nl2br(escapeHtml(row.message)) +
              "</p>";
            if ($details.length === 0) {
              // inserisci dopo l'elemento cliccato
              $(
                '<div class="wpsmart-message-details" data-id="' +
                  id +
                  '">' +
                  html +
                  "</div>"
              ).insertAfter($(e.currentTarget));
            } else {
              $details.html(html);
            }
            $('.wpsmart-message-details[data-id="' + id + '"]').slideDown();
            $('.wpsmartfeedback-entry[data-id="' + id + '"]').addClass("open");
          } else {
            alert("Entry not found.");
          }
        }
      );
    });
  });
})(jQuery);
