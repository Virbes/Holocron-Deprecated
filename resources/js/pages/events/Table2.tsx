// import moment from 'moment';
// import { Link } from 'react-router-dom';

// export const Table2 = () => {

//     const getRandomDate = () => {
//         const start = moment().year(2020).startOf('year'); // Fecha de inicio (1 de enero de 2020)
//         const end = moment().year(2023).endOf('year'); // Fecha de fin (31 de diciembre de 2023)
//         const diff = end.diff(start); // Diferencia en milisegundos entre las dos fechas
//         const randomDiff = Math.random() * diff; // Diferencia aleatoria dentro del rango
//         const randomDate = start.clone().add(randomDiff, 'milliseconds'); // Fecha aleatoria generada

//         return randomDate.format('LLLL'); // Formato 'Friday, July 26, 2024 9:15 PM'
//     }

//     const getRandomDistances = () => {
//         const distances = Array.from(
//             { length: Math.floor(Math.random() * 3) + 1 },
//             () => Math.floor(Math.random() * 10) + 1
//         );

//         return distances;
//     }




//     return (
//         <div className="flex flex-col mb-10 border rounded-lg">
//             <div className="-m-1.5 overflow-x-auto">
//                 <div className="p-1.5 min-w-full inline-block align-middle">
//                     <div className="overflow-hidden">
//                         <table className="min-w-full divide-y divide-gray-200">
//                             <thead>
//                                 <tr>
//                                     <th scope="col" className="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase">EVENTO</th>
//                                     <th scope="col" className="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase">FECHA</th>
//                                     <th scope="col" className="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase">DISTANCIA</th>
//                                     <th scope="col" className="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">ACCIÓN</th>
//                                 </tr>
//                             </thead>
//                             <tbody>
//                                 <tr className="odd:bg-white even:bg-gray-100 hover:bg-gray-100">
//                                     <td className="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-800">John Brown</td>
//                                     <td className="px-6 py-4 whitespace-nowrap text-sm text-gray-800">{getRandomDate()}</td>
//                                     <td className="px-6 py-4 whitespace-nowrap text-sm text-gray-800">
//                                         {
//                                             getRandomDistances().map((distances, index) => (
//                                                 <span key={index} className="bg-indigo-100 text-white text-xs font-medium me-2 px-2.5 py-0.5 rounded dark:bg-indigo-900 ">
//                                                     {distances} Km
//                                                 </span>
//                                             ))
//                                         }
//                                     </td>
//                                     <td className="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
//                                         <Link to="detalle" className="inline-flex items-center gap-x-2 text-sm font-semibold rounded-lg border border-transparent text-blue-600 hover:text-blue-800 focus:outline-none focus:text-blue-800 disabled:opacity-50 disabled:pointer-events-none">
//                                             Leer más
//                                         </Link>
//                                     </td>
//                                 </tr>

//                                 <tr className="odd:bg-white even:bg-gray-100 hover:bg-gray-100">
//                                     <td className="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-800">Jim Green</td>
//                                     <td className="px-6 py-4 whitespace-nowrap text-sm text-gray-800">{getRandomDate()}</td>
//                                     <td className="px-6 py-4 whitespace-nowrap text-sm text-gray-800">
//                                         {
//                                             getRandomDistances().map((distances, index) => (
//                                                 <span key={index} className="bg-indigo-100 text-white text-xs font-medium me-2 px-2.5 py-0.5 rounded dark:bg-indigo-900 ">
//                                                     {distances} Km
//                                                 </span>
//                                             ))
//                                         }
//                                     </td>
//                                     <td className="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
//                                         <Link to="detalle" className="inline-flex items-center gap-x-2 text-sm font-semibold rounded-lg border border-transparent text-blue-600 hover:text-blue-800 focus:outline-none focus:text-blue-800 disabled:opacity-50 disabled:pointer-events-none">
//                                             Leer más
//                                         </Link>
//                                     </td>
//                                 </tr>

//                                 <tr className="odd:bg-white even:bg-gray-100 hover:bg-gray-100">
//                                     <td className="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-800">Joe Black</td>
//                                     <td className="px-6 py-4 whitespace-nowrap text-sm text-gray-800">{getRandomDate()}</td>
//                                     <td className="px-6 py-4 whitespace-nowrap text-sm text-gray-800">
//                                         {
//                                             getRandomDistances().map((distances, index) => (
//                                                 <span key={index} className="bg-indigo-100 text-white text-xs font-medium me-2 px-2.5 py-0.5 rounded dark:bg-indigo-900 ">
//                                                     {distances} Km
//                                                 </span>
//                                             ))
//                                         }
//                                     </td>
//                                     <td className="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
//                                         <Link to="detalle" className="inline-flex items-center gap-x-2 text-sm font-semibold rounded-lg border border-transparent text-blue-600 hover:text-blue-800 focus:outline-none focus:text-blue-800 disabled:opacity-50 disabled:pointer-events-none">
//                                             Leer más
//                                         </Link>
//                                     </td>
//                                 </tr>

//                                 <tr className="odd:bg-white even:bg-gray-100 hover:bg-gray-100">
//                                     <td className="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-800">Edward King</td>
//                                     <td className="px-6 py-4 whitespace-nowrap text-sm text-gray-800">{getRandomDate()}</td>
//                                     <td className="px-6 py-4 whitespace-nowrap text-sm text-gray-800">
//                                         {
//                                             getRandomDistances().map((distances, index) => (
//                                                 <span key={index} className="bg-indigo-100 text-white text-xs font-medium me-2 px-2.5 py-0.5 rounded dark:bg-indigo-900 ">
//                                                     {distances} Km
//                                                 </span>
//                                             ))
//                                         }
//                                     </td>
//                                     <td className="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
//                                         <Link to="detalle" className="inline-flex items-center gap-x-2 text-sm font-semibold rounded-lg border border-transparent text-blue-600 hover:text-blue-800 focus:outline-none focus:text-blue-800 disabled:opacity-50 disabled:pointer-events-none">
//                                             Leer más
//                                         </Link>
//                                     </td>
//                                 </tr>

//                                 <tr className="odd:bg-white even:bg-gray-100 hover:bg-gray-100">
//                                     <td className="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-800">Jim Red</td>
//                                     <td className="px-6 py-4 whitespace-nowrap text-sm text-gray-800">{getRandomDate()}</td>
//                                     <td className="px-6 py-4 whitespace-nowrap text-sm text-gray-800">
//                                         {
//                                             getRandomDistances().map((distances, index) => (
//                                                 <span key={index} className="bg-indigo-100 text-white text-xs font-medium me-2 px-2.5 py-0.5 rounded dark:bg-indigo-900 ">
//                                                     {distances} Km
//                                                 </span>
//                                             ))
//                                         }
//                                     </td>
//                                     <td className="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
//                                         <Link to="detalle" className="inline-flex items-center gap-x-2 text-sm font-semibold rounded-lg border border-transparent text-blue-600 hover:text-blue-800 focus:outline-none focus:text-blue-800 disabled:opacity-50 disabled:pointer-events-none">
//                                             Leer más
//                                         </Link>
//                                     </td>
//                                 </tr>
//                             </tbody>
//                         </table>
//                     </div>
//                 </div>
//             </div>
//         </div>
//     );
// }
