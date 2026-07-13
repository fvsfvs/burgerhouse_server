window.addEventListener('load', function(){

	let titles = document.querySelectorAll('.name');
	let pluses = document.querySelectorAll('.plus');
	let deletions = document.querySelectorAll('.delete');
	let edits = document.querySelectorAll('.edit');
	let editTitle = document.querySelector('.edit-title');
	let editDesc = document.querySelector('.edit-description');
	let delCB = document.getElementById('del-cb');
	let idSetter = document.getElementById('id-setter');
	let form = document.getElementById('form-main');
	let parentSetter = document.getElementById('parent-setter');
	let addLinks = document.querySelectorAll('.add-link');
	let submitButton = document.querySelector('.submit');
	let addParentCheck = document.querySelectorAll('.new-parent');
	let selectParent = document.querySelector('.parent-select');


	for (i = 0; i < edits.length; i++) {
		edits[i].addEventListener('click', function(e){
			let parentEl = this.parentElement;
			let objectChildren = parentEl.querySelectorAll('.object-user');
            let edTitle = parentEl.querySelector('.name-a');
			let edDesc = parentEl.querySelector('.admin-description');
			editTitle.disabled = false;
			editDesc.disabled = false;
			submitButton.disabled = false;
			selectParent.disabled = false;
			editTitle.focus();
			editTitle.innerText = edTitle.innerText;
			editDesc.innerText = edDesc.innerText;
			idSetter.value = parentEl.dataset.id;
			for (a = 0; a < selectParent.length; a++) {
				selectParent[a].classList.remove('none');
				if (selectParent[a].value === idSetter.value) {
					selectParent[a].classList.add('none');
					console.dir(parentEl.dataset.id);

				}
				for (q = 0; q < objectChildren.length; q++){
					if (objectChildren[q].dataset.id === selectParent[a].value) {
						selectParent[a].classList.add('none');
					}
					console.dir(objectChildren[q].dataset.id);
				}
				if (selectParent[a].value === parentEl.dataset.par) {
					selectParent[a].selected = true;
				}
			}
			delCB.value = 0;
		});
	}
	
	for (i = 0; i < addLinks.length; i++) {
		addLinks[i].addEventListener('click', function(e){
			e.preventDefault();
			editTitle.disabled = false;
			editDesc.disabled = false;
			submitButton.disabled = false;
			selectParent.disabled = false;
			editTitle.focus();
			editTitle.innerText = "";
			editDesc.innerText = "";
			for (a = 0; a < selectParent.length; a++) {
				selectParent[a].disabled = false;
				if (selectParent[a].value === this.dataset.id) {
					selectParent[a].selected = true;
				}
			}
			idSetter.value = 0;
			parentSetter.value = this.dataset.id;
			delCB.value = 0;
		});
	}

	for (i = 0; i < pluses.length; i++) {
		pluses[i].addEventListener('click', function(e){
			let parentEl = this.parentElement;
            let curUl = parentEl.querySelectorAll('.uls');
			if (this.src == this.baseURI + "assets/img/plus-min.png"){
				this.src = this.baseURI + "assets/img/minus-min.png";
			}
			else if (this.src == this.baseURI + "assets/img/minus-min.png") {
				this.src = this.baseURI + "assets/img/plus-min.png";
			}
            curUl[0].classList.toggle('none');
			console.dir(this);
		});
	}
	for (i = 0; i < titles.length; i++) {
		titles[i].addEventListener('click', function(e){
			let parentEl = this.parentElement;
            let description = parentEl.querySelectorAll('.description');
            description[0].classList.toggle('none');
			console.dir(parentEl);
		});
	}
	for (i = 0; i < deletions.length; i++) {
		deletions[i].addEventListener('click', function(e){
			let parentEl = this.parentElement;
			let del = confirm('Вы хотите удалить этот объект и всех потомков?');
			if (del) {
				delCB.value = parentEl.dataset.id;
				form.submit();
			}
			else {
				delCB.value = 0;
			}

		});
	}
});
