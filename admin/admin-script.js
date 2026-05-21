console.log("JS darbojas!")

let edit = false;

document.querySelector('#new-btn').addEventListener('click', showModal)
document.querySelector('.close-modal').addEventListener('click', hideModal)
document.addEventListener('click', handleTableClick)
document.querySelector("#pieteikumuForma").addEventListener('submit', handleFormSubmit)

fetchPieteikumi()

function showModal(){
    document.querySelector('.modal').style.display = 'flex'
}

function hideModal(){
    document.querySelector('.modal').style.display = 'none'
    document.querySelector("#pieteikumuForma").reset()
    edit = false
}

async function fetchPieteikumi(){
    try{
        const response = await fetch('api/pieteikumi-api.php')
        const pieteikumi = await response.json()

        let template = ""
        pieteikumi.forEach( p => {
            template += `
                    <tr data-id="${p.pienakums_id}">
                        <td>${p.pienakums_id}</td>
                        <td>${p.vards}</td>
                        <td>${p.uzvards}</td>
                        <td>${p.epasts}</td>
                        <td>${p.talrunis}</td>
                        <td>${p.datums}</td>
                        <td>${p.status}</td>
                        <td>
                            <a class="pieteikums-item btn-edit"><i class = "fa fa-edit"></i></a>
                            <a class="pieteikums-delete btn-delete"><i class = "fa fa-trash"></i></a>
                        </td>
                    </tr>
            `
        })

        document.querySelector("#pieteikumi").innerHTML = template

    }catch(err){
        alert("Neizdevas ielādēt datus!. Mēģiniet vēlreiz!")
        console.error(err)
    }
}

async function handleTableClick(e){
    const editBtn = e.target.closest('.pieteikums-item')
    const deleteBtn = e.target.closest('.pieteikums-delete')

    if(editBtn){
        e.preventDefault()
        const row = editBtn.closest('tr')
        const id = row.getAttribute('data-id')
        // console.log(id)
        await editPieteikums(id)
    }

    if(deleteBtn){
        e.preventDefault()
        const row = deleteBtn.closest('tr')
        const id = row.getAttribute('data-id')
        // console.log(id)
        
        if(confirm("Vai tiešām vēlies dzēst šo pieteikumu?")){
            await deletePieteikums(id)
            await fetchPieteikumi()
        }
    }
}

async function editPieteikums(id){
    try{
        const response = await fetch(`api/pieteikumi-api.php?id=${id}`)
        const pieteikums = await response.json()

        document.querySelector("#vards").value = pieteikums.vards
        document.querySelector("#uzvards").value = pieteikums.uzvards
        document.querySelector("#epasts").value = pieteikums.epasts
        document.querySelector("#talrunis").value = pieteikums.talrunis
        document.querySelector("#apraksts").value = pieteikums.apraksts
        document.querySelector("#statuss").value = pieteikums.status
        document.querySelector("#piet_ID").value = pieteikums.pienakums_id
        
        edit = true
        showModal()
    }catch(err){
        alert("Neizdevas ielādēt pieteikumu!. Mēģiniet vēlreiz!")
        console.error(err)
    }
}

async function handleFormSubmit(e){
    e.preventDefault()

    const formData = {
        vards: document.querySelector('#vards').value,
        uzvards: document.querySelector('#uzvards').value,
        epasts: document.querySelector('#epasts').value,
        talrunis: document.querySelector('#talrunis').value,
        apraksts: document.querySelector('#apraksts').value,
        status: document.querySelector('#statuss').value
    }

    const id = document.querySelector('#piet_ID').value
    const method = edit ? 'PUT' : 'POST'
    const url = edit ? `api/pieteikumi-api.php?id=${id}` : 'api/pieteikumi-api.php'

    try{
        await fetch(url, {
            method: method,
            headers: {'Content-Type':'application/json'},
            body: JSON.stringify(formData)
        })
        
        hideModal()
        await fetchPieteikumi()

    }catch(err){
        alert("Neizdevas ielādēt pieteikumu!. Mēģiniet vēlreiz!")
        console.error(err)
    }

}

async function deletePieteikums(id){
    try{
        await fetch(`api/pieteikumi-api.php?id=${id}`,{
            method: 'DELETE'
        })
    }catch(err){
        alert("Neizdevas ielādēt pieteikumu!. Mēģiniet vēlreiz!")
        console.error(err)
    }
}

