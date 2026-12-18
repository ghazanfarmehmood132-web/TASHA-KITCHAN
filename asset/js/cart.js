// document.addEventListener('DOMContentLoaded', (event) => {
//     console.log('DOM fully loaded and parsed');
//     var products = data;
//     const create_items =() => {
//         let html = '';
//         for (const [key, value] of Object.entries(products)) {
//             html += `
//             <div class="col-md-4 mb-3">
//                         <div class="card p-3 position-relative">
//                             <span class="badge badge-new">New</span>
//                             <img src="asset/images/${value.featured_image}" class="img-fluid" alt="AG-2025 Air Fryer">
//                             <h6>${value.title}</h6>
//                             <p class="price">Rs. ${value.price}</p>
//                             <a href="/card_fourdetail.html?item=${key}" class="btn btn-red w-100">VIEW DETAILS</a>
//                         </div>
//                     </div>`;
//         }
//         return html;
//     }
// // 
//     document.getElementById('galary').innerHTML = create_items();
//     const set_detail_page = () => {
        
//     }

//     console.log(products);
// });