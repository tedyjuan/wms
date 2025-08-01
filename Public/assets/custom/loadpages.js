function tocontroller(controller, active, sub_uom) {
	var base = BASE_URL;
	var url = base + controller;
	showLoader();
	loadform(url, active);
}


function loadform(url, active) {
	showLoader();
	$("#contentdata").load(url);
	hideLoader();
	return false;
}


function showLoader() {
	const loader = document.querySelector(".loader-overlay");
	loader.style.display = "flex";
	setTimeout(() => {
		loader.classList.add("active");
	}, 10);
}

function hideLoader() {
	const loader = document.querySelector(".loader-overlay");
	loader.classList.remove("active");
	setTimeout(() => {
		loader.style.display = "none";
	}, 500);
}

function swet_sukses(pesan) {
	Swal.fire({
		icon: "success",
		title: pesan,
		showConfirmButton: false,
		timer: 2000,
	});
}
function swet_gagal(pesan) {
	Swal.fire({
		icon: "info",
		title: pesan,
		showConfirmButton: false,
		timer: 2000,
	});
}

function hapus(uuid, url_hapus, load_grid) {
	Swal.fire({
		icon: "question",
		title: "Apakah Anda Yakin!",
		text: "Data Ini Akan Di Hapus Secara Permanen",
		showCancelButton: true,
		confirmButtonColor: "#3085d6",
		cancelButtonColor: "#d33",
		cancelButtonText: "Batal",
		confirmButtonText: "Ya !",
		reverseButtons: true,
	}).then((result) => {
		if (result.value) {
			$.ajax({
				type: "POST",
				url: url_hapus,
				method: "POST",
				dataType: "JSON",
				data: {
					uuid: uuid,
					token: $("#token").val(),
				},
				success: function (data) {
					if (data.hasil == "true") {
						var base = BASE_URL;
						var url = base + load_grid;
						hideLoader();
						swet_sukses(data.pesan);
						loadform(url);
					} else {
						Swal.fire({
							icon: "info",
							title: "Information",
							text: data.pesan,
						});
					}
				},
			});
		} else if (result.dismiss === "cancel") {
			Swal.fire({
				icon: "info",
				title: "Information",
				html: "Batal Dihapus",
			});
		}
	});
}
