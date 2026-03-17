const petForm = document.getElementById("petForm");
const petList = document.getElementById("petList");

let pets = JSON.parse(localStorage.getItem("pets")) || [];

function savePets() {
    localStorage.setItem("pets", JSON.stringify(pets));
}

function displayPets() {
    petList.innerHTML = "";
    pets.forEach((pet, index) => {
        const card = document.createElement("div");
        card.className = "pet-card";

        card.innerHTML = `
            <img src="${pet.image}" alt="${pet.name}">
            <div class="info">
                <h3>${pet.name}</h3>
                <p>Type: ${pet.type}</p>
                <p>Age: ${pet.age} years</p>
                <button class="${pet.adopted ? 'adopted' : ''}" 
                        onclick="adoptPet(${index})"
                        ${pet.adopted ? 'disabled' : ''}>
                    ${pet.adopted ? 'Adopted' : 'Adopt Me'}
                </button>
            </div>
        `;
        petList.appendChild(card);
    });
}

petForm.addEventListener("submit", function(e) {
    e.preventDefault();

    const newPet = {
        name: name.value,
        type: type.value,
        age: age.value,
        image: image.value,
        adopted: false
    };

    pets.push(newPet);
    savePets();
    displayPets();
    petForm.reset();
});

function adoptPet(index) {
    pets[index].adopted = true;
    savePets();
    displayPets();
}

displayPets();
