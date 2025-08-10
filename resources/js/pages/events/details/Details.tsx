// import { useState } from 'react';

// import gymperweb from '../../../assets/images/events/gymperweb.jpg';

// import { Description } from './Description';
// import { Route } from './Route';
// import { Kit } from './Kit';
// import { Awards } from './Awards';
// import { Sponsors } from './Sponsors';
// import { AppLayout } from '@/layouts';


// export const Details: React.FC = () => {

//     const [view, setView] = useState('description');


//     return (
//         <AppLayout>
//             <div className="flex gap-20 pt-20">

//                 <div className="flex justify-center w-1/4 p-4 text-center border-r-2">
//                     <div className="px-5">
//                         <h2 className="text-blue-950 font-bold text-2xl">Virtual Run GYMPERWEB</h2>
//                         <img src={gymperweb} className="border rounded-lg shadow mt-5 mb-5" />

//                         <div className="flex flex-col gap-2">
//                             <button
//                                 className="bg-yellow-400 w-full border-dark text-gray-900 px-6 py-2 rounded-full font-bold text-sm hover:bg-yellow-300 transition duration-300"
//                                 onClick={() => setView('description')}
//                             >
//                                 DESCRIPCIÓN
//                             </button>

//                             <button
//                                 className="bg-yellow-400 w-full text-gray-900 px-6 py-2 rounded-full font-bold text-sm hover:bg-yellow-300 transition duration-300"
//                                 onClick={() => setView('route')}
//                             >
//                                 RUTA
//                             </button>

//                             <button
//                                 className="bg-yellow-400 w-full text-gray-900 px-6 py-2 rounded-full font-bold text-sm hover:bg-yellow-300 transition duration-300"
//                                 onClick={() => setView('kit')}
//                             >
//                                 KIT
//                             </button>

//                             <button
//                                 className="bg-yellow-400 w-full text-gray-900 px-6 py-2 rounded-full font-bold text-sm hover:bg-yellow-300 transition duration-300"
//                                 onClick={() => setView('awards')}
//                             >
//                                 PREMIACIÓN
//                             </button>
//                         </div>

//                     </div>
//                 </div>

//                 <div className="w-full">

//                     {
//                         view === 'description' && <Description />
//                     }
//                     {
//                         view === 'route' && <Route />
//                     }
//                     {
//                         view === 'kit' && <Kit />
//                     }
//                     {
//                         view === 'awards' && <Awards />
//                     }

//                 </div>

//             </div>

//             <Sponsors />

//         </AppLayout>
//     );
// }
