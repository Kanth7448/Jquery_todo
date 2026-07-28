$(document).ready(function () {
  loadData();

  $("#addBtn").click(function () {
    var task = $("#task").val();

    if (task == "") {
      alert("Enter Task");
      return;
    }

    $.ajax({
      url: "insert.php",

      type: "POST",

      data: {
        task: task,
      },

      success: function (response) {
        console.log(response);

        $("#task").val("");

        loadData();
      },
    });
  });
});

function loadData() {
  $.ajax({
    url: "fetch.php",

    type: "GET",

    success: function (response) {
      $("#list").html(response);
    },
  });
}

$(document).on("click", ".delete", function () {
  var id = $(this).data("id");

  $.ajax({
    url: "delete.php",

    type: "POST",

    data: {
      id: id,
    },

    success: function (response) {
      console.log(response);

      loadData();
    },
  });
});

$(document).on("click", ".edit", function () {
  var id = $(this).data("id");

  var current = $(this).siblings(".text").text();

  var updated = prompt("Edit Task", current);

  if (updated != null && updated != "") {
    $.ajax({
      url: "update.php",

      type: "POST",

      data: {
        id: id,
        task: updated,
      },

      success: function (response) {
        console.log(response);

        loadData();
      },
    });
  }
});
