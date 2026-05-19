$("#tablePatients").DataTable({
    pageLength: 25,
    lengthChange: false,
    info: false,
    responsive: true, // ← ajoute cette ligne
    language: {
        search: "",
        zeroRecords: "Aucun résultat trouvé",
        emptyTable: "Aucune donnée disponible",
        paginate: {
            previous: "←",
            next: "→",
        },
    },
    pageLength: 5,
    lengthMenu: [5, 10, 25, 50],
});

$("#tablePatients_filter input")
    .attr("placeholder", "Rechercher un patient...")
    .addClass("form-control");
