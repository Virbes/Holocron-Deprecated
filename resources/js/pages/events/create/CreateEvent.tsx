// import { faLocationDot, faPlus } from "@fortawesome/free-solid-svg-icons";
// import { FontAwesomeIcon } from "@fortawesome/react-fontawesome";

// import { AppLayout } from "@/layouts";
// import { Input, Label, Select, Submit } from "@/components/UI";

// export const CreateEvent: React.FC = () => {
//     return (
//         <AppLayout>
//             <div className="bg-holocron shadow-md rounded-lg p-6">

//                 <form>
//                     <div className="flex">

//                         <div className="w-1/3">
//                             <div className="bg-white mx-auto" style={{ width: '300px', height: '300px' }}>
//                                 <p style={{ padding: '100px' }}>Logo del Evento</p>
//                                 <p style={{ padding: '10px' }} className="bg-blue-800 text-white text-center">Elegir Archivo</p>
//                             </div>

//                             <br /><br />

//                             <div className="bg-white mx-auto" style={{ width: '300px', height: '300px' }}>
//                                 <p style={{ padding: '100px' }}>Logo del Evento</p>
//                                 <p style={{ padding: '10px' }} className="bg-blue-800 text-white text-center">Elegir Archivo</p>
//                             </div>
//                         </div>

//                         <div className="w-2/3 p-6">
//                             <div>
//                                 <Label>ID del evento</Label>
//                                 <Input type="text" name="id" />
//                             </div>
//                             <div>
//                                 <Label>Nombre del evento</Label>
//                                 <Input name="name" />
//                             </div>
//                             <div>
//                                 <Label htmlFor="location">Lugar del evento</Label>
//                                 <div className="relative">
//                                     <Input name="location" />
//                                     <div className="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
//                                         <FontAwesomeIcon icon={faLocationDot} className="h-5 w-5 text-gray-400" />
//                                     </div>
//                                 </div>
//                             </div>
//                             <div>
//                                 <Label htmlFor="modality">Modalidad</Label>
//                                 <Select>
//                                     <option value="Presencial">Presencial</option>
//                                     <option value="Virtual">Virtual</option>
//                                 </Select>
//                             </div>
//                             <div>
//                                 <Label>Precio</Label>
//                                 <Input name="price" />
//                             </div>
//                             <div>
//                                 <Label>Tipo de carrera</Label>
//                                 <Select>
//                                     <option value="Asfalto">Asfalto</option>
//                                 </Select>
//                             </div>
//                             <div>
//                                 <Label>Fecha de Inicio</Label>
//                                 <Input name="startDate" placeholder="dd / mm / aaaa" />
//                             </div>
//                             <div>
//                                 <Label>Fecha de término</Label>
//                                 <Input name="endDate" placeholder="dd / mm / aaaa" />
//                             </div>
//                             <div>
//                                 <Label>Hora de Inicio</Label>
//                                 <Input name="startTime" placeholder="-- : -- --" />
//                             </div>
//                             <div>
//                                 <Label>Hora de término</Label>
//                                 <Input name="endTime" placeholder="-- : -- --" />
//                             </div>
//                             <div className="mt-6">
//                                 <Submit disabled={true} className="bg-blue-500 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-md">
//                                     <FontAwesomeIcon icon={faPlus} className="mr-4" />
//                                     Agregar Evento
//                                 </Submit>
//                             </div>
//                         </div>
//                     </div>
//                 </form>
//             </div>
//         </AppLayout>
//     )
// }