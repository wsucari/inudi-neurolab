// Ampliacion de la imagen original sin alterar el archivo.
document.querySelectorAll('#anatomia363 [data-zoom]').forEach(control=>{control.addEventListener('input',()=>{const img=control.closest('figure').querySelector('img');if(img)img.style.width=Number(control.value)+'%';});});
