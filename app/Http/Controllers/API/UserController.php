<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

use App\Models\User;
use App\Models\Subscription;
use App\Models\InternetService;
use App\Models\SubscriptionInternetService;
use App\Models\SubscriptionPayment;

use App\Services\WhatsAppService;

use GuzzleHttp\Client;
use Carbon\Carbon;

class UserController extends Controller
{

    // WhatsApp

    protected $whatsAppService;

    public function __construct(WhatsAppService $whatsAppService)
    {
        $this->whatsAppService = $whatsAppService;
    }

    /* public function sendW($type, $uuid)
    {
        $user = User::whereUuid($uuid)->first();
        $to = "+14695463570"; // Número de WhatsApp del cliente
        $imgPath = "http://skylink.infinityfreeapp.com/assets/images/logos/skylink.png"; // URL pública al PDF

        $whatsappService = new \App\Services\WhatsAppService();
        $whatsappService->sendInfo($to, $imgPath);

        return response()->json(['message' => 'WhatsApp enviado']);
    } */

    public function sendW($type, $uuid, $dates)
    {
        $user = User::whereUuid($uuid)->firstOrFail();
        $whatsappService = new \App\Services\WhatsAppService();
        $success = false; // Por defecto

        switch ($type) {
            case 'new_user':
                $success = $whatsappService->sendRegistro(
                    $user->phone,
                    $user->firstname
                );
                break;

            case 'update_plan':

                if($dates->service_name = 'basic'){
                    $nombrePlan = 'Basico';
                } elseif ($dates->service_name =  'advanced'){
                    $nombrePlan = 'Avanzado';
                }elseif($dates->service_name =  'premium'){
                    $nombrePlan = 'Premium';
                }else{
                    $nombrePlan = 'Internet';
                }

                $velocidad = $dates->speed . ' Megas';
                $costoTotal = $dates->price;
                $imagen = $user->picture;

                $success = $whatsappService->sendPlanActualizado(
                    $user->id,
                    $user->phone,
                    $user->firstname,
                    $nombrePlan,
                    $velocidad,
                    $costoTotal,
                    $imagen
                );
                break;

            case 'invoice':
                if($dates->service_name = 'basic'){
                    $nombrePlan = 'Basico';
                } elseif ($dates->service_name =  'advanced'){
                    $nombrePlan = 'Avanzado';
                }elseif($dates->service_name =  'premium'){
                    $nombrePlan = 'Premium';
                }else{
                    $nombrePlan = 'Internet';
                }

                $velocidad = $dates->speed . ' Megas';
                $costoTotal = $dates->price;
                $imagen = $user->picture;
                
                $success = $whatsappService->sendInvoice(
                    $user->id,
                    $user->phone,
                    $user->firstname,
                    $nombrePlan,
                    $velocidad,
                    $costoTotal,
                    $imagen
                );
                break;

            case 'sendOverdueInvoice':
                if($dates->service_name = 'basic'){
                    $nombrePlan = 'Basico';
                } elseif ($dates->service_name =  'advanced'){
                    $nombrePlan = 'Avanzado';
                }elseif($dates->service_name =  'premium'){
                    $nombrePlan = 'Premium';
                }else{
                    $nombrePlan = 'Internet';
                }

                $velocidad = $dates->speed . ' Megas';
                $costoTotal = $dates->price;
                $imagen = $user->picture;
                
                $success = $whatsappService->sendOverdueInvoice(
                    $user->id,
                    $user->phone,
                    $user->firstname,
                    $nombrePlan,
                    $velocidad,
                    $costoTotal,
                    $imagen
                );
                break;

            default:
                return false; // Tipo no válido
        }

        return $success; // true o false
    }

    public function index(Request $request)
    {
        $searchv = $request->get('searchv', false);
        $role = $request->get('role', false);

        try {
            $users = User::when($searchv, function($query) use ($searchv) {
                // Dividir el valor de búsqueda en firstnames y apellidos
                $names = explode(' ', $searchv, 2); // Divide en dos partes: firstname y apellido

                if (count($names) === 2) {
                    // Buscar por firstname y apellido
                    return $query->where(function($query) use ($names) {
                        $query->where('firstname', 'LIKE', "%{$names[0]}%")
                            ->where('lastname', 'LIKE', "%{$names[1]}%");
                    });
                } else {
                    // Buscar solo por firstname o apellido si solo hay una parte
                    return $query->where(function($query) use ($searchv) {
                        $query->where('firstname', 'LIKE', "%{$searchv}%")
                            ->orWhere('lastname', 'LIKE', "%{$searchv}%")
                            ->orWhere('email', 'LIKE', "%{$searchv}%")
                            ->orWhere('phone', 'LIKE', "%{$searchv}%");
                    });
                }
            })->when($role, function($query) use($role) {
                return $query->whereHas('role', function($roleQuery) use ($role) {
                    $roleQuery->where('id', $role);
                });
            })->paginate(100);

            return response()->json([
                'status'  => true,
                'message' => null,
                'users'   => $users
            ]);   
        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage() // Proporcionar el mensaje de error para depuración
            ]);  
        }
    }

    public function create(Request $request)
    {
        $firstname = $request->get('firstname', false);
        $lastname = $request->get('lastname', false);
        $email = $request->get('email', false);
        $phone = $request->get('phone', false);
        $roleId = $request->get('role_id', false);
        $password = $request->get('password', false);

        DB::beginTransaction();
        try {
            $user = new User();
            $user->firstname = $firstname;
            $user->lastname = $lastname;
            $user->email = $email;
            $user->role_id = $roleId;
            $user->phone = '+521' . $phone;
            $user->password = Hash::make($password);
            $user->picture = null;
            $user->save();

            /* if ($request->hasFile('picture')) {
                $file = $request->file('picture');
                $profileImagePath = $file->storeAs(
                    'users/' . $user->id,
                    $file->getClientOriginalName(),
                    'public'
                );

                $profileImageName = $file->getClientOriginalName(); // Obtener solo el firstname del archivo

                $current = 'users/' . $user->id . '/' . $user->picture;
                if (Storage::disk('public')->exists($current)) {
                    Storage::disk('public')->delete($current);
                }
                $user->picture = $profileImageName;
                $user->update();
            } */


            /* $this->sendW('new_user', $user->uuid, $dates = null); */
                

            /* $params = array(
                'firstname' => $user->firstname,
                'lastname' => $user->lastname,
                'email' => $user->email,
                'password' => $password, // Enviar la contraseña generada sin hash
            );

            $send_welcome_mail = new WelcomeMail($params);
            dispatch($send_welcome_mail)->onQueue('send_welcome_mail'); */

            DB::commit();
            return response()->json([
                'status' => true,
                'message' => 'Usuario creado y correo enviado',
                'uuid' => $user->uuid,
            ]);
        } catch (Exception $e) {
            DB::rollback();
            return response()->json([
                'status' => false,
                'message' => 'Error: ' . $e->getMessage(),
                'uuid' => false
            ]);
        }
    }

    public function edit(Request $request, $uuid){
        try {
            $user = User::whereUuid($uuid)->first();
            $subscription = Subscription::where('user_id',$user->id)->first();
            $internetService = InternetService::where('user_id',$user->id)->first();
            /* dd($internetService); */
            return response()->json(array(
                'status'  => true,
                'message' => null,
                'user'  => $user,
                'subscription' => $subscription,
                'internetService' => $internetService
            ));   
        } catch (Exception $e) {
                    DB::rollback();
            return response()->json(array(
                'status' => false,
                'message' => 'Error'
            ));  
        }
    }

    public function update(Request $request, $uuid)
    {
        // Validar los datos recibidos
        $request->validate([
            'email' => 'required|email',
            'firstname' => 'required|string|max:255',
            'lastname' => 'required|string|max:255',
            'phone' => 'nullable|string|max:15',
            'role_id' => 'required|exists:roles,id',
            'picture' => 'nullable|image|max:2048', // Opcional: imagen máxima 2 MB
            'subscription_plan' => 'required|string|in:basic,advanced,premium',
            'subscription_start_date' => 'required|date',
            /* 'subscription_end_date' => 'required|date|after:subscription_start_date', */
            'service_name' => 'nullable|string|max:255',
            'speed' => 'nullable|integer|min:1',
            'price' => 'nullable|numeric|min:0',
            'sn' => 'nullable|string|max:255',
            'ip' => 'nullable|string|max:255',
            'service_id' => 'nullable|exists:internet_services,id',
        ]);

        try {
            // Iniciar una transacción para mantener la consistencia
            DB::beginTransaction();

            // Buscar el usuario
            $user = User::where('uuid', $uuid)->firstOrFail();

            // Actualizar datos del usuario
            $user->update([
                'email' => $request->email,
                'firstname' => $request->firstname,
                'lastname' => $request->lastname,
                'phone' => $request->phone,
                'role_id' => $request->role_id,
            ]);

            // Manejar la imagen (si se subió)
            /* if ($request->hasFile('picture')) {
                $path = $request->file('picture')->store('profiles', 'public');
                $user->update(['picture' => $path]);
            } */
            if ($request->hasFile('picture')) {
                $file = $request->file('picture');

                // 1. Define la ruta de destino dentro de la carpeta pública
                $destinationPath = public_path('users/' . $user->id);
                $profileImageName = $file->getClientOriginalName();
                
                // 2. Mueve el archivo a la nueva ubicación
                $file->move($destinationPath, $profileImageName);

                // 3. No necesitas eliminar nada, ya que es un nuevo registro
                
                // 4. Actualiza el nombre de la imagen en el modelo
                $user->picture = $profileImageName;
                $user->update();
            }

            // Actualizar o crear la suscripción
            if($request->subscription_end_date == null){
                $request->subscription_end_date = Carbon::now();
            }

            $subscription = Subscription::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'plan' => $request->subscription_plan,
                    'start_date' => $request->subscription_start_date,
                    'end_date' => $request->subscription_end_date,
                ]
            );

            if($request->subscription_plan){

                $request->service_name = $request->subscription_plan;
                // Crear un nuevo servicio de internet si se especifica
                if ($request->service_name) {
                    $userinterserv = InternetService::where('user_id',$user->id)->first();
                    if($userinterserv){
                        InternetService::whereId($userinterserv->id)->update(['deleted_at' => Carbon::now()]);
                    }

                    $internetService = InternetService::updateOrCreate([
                        'user_id' => $user->id,
                        'service_name' => $request->service_name,
                        'speed' => $request->speed,
                        'price' => $request->price,
                        'type' => $request->type,
                        'sn' => $request->sn,
                        'ip' => $request->ip,
                    ]);
                } elseif ($request->service_id) {
                    $internetService = InternetService::find($request->service_id);
                }

                // Asociar la suscripción con el servicio de internet
                if (isset($internetService)) {
                    SubscriptionInternetService::updateOrCreate(
                        ['subscription_id' => $subscription->id],
                        ['internet_service_id' => $internetService->id]
                    );
                }
            }

            /* if ($subscription) {
                $today = now();
                $nextPaymentDate = $today->day <= 15
                    ? $today->copy()->day(15)
                    : $today->copy()->addMonth()->day(15);

                $exists = SubscriptionPayment::where('subscription_id', $subscription->id)
                    ->whereDate('payment_date', $nextPaymentDate->toDateString())
                    ->where('status', 'pending')
                    ->exists();

                if (! $exists) {
                    SubscriptionPayment::create([
                        'subscription_id' => $subscription->id,
                        'payment_date'    => $nextPaymentDate->toDateString(), // guarda solo la fecha
                        'amount'          => $request->price,
                        'payment_method'  => 'efectivo',
                        'status'          => 'pending',
                    ]);
                }
            } */

            if ($subscription) {
                $today = now();
                $nextPaymentDate = $today->day <= 15
                    ? $today->copy()->day(15)
                    : $today->copy()->addMonth()->day(15);

                $exists = SubscriptionPayment::where('subscription_id', $subscription->id)
                    ->whereDate('payment_date', $nextPaymentDate->toDateString())
                    ->where('status', 'pending')
                    ->exists();

                if (! $exists) {
                    SubscriptionPayment::create([
                        'subscription_id' => $subscription->id,
                        'payment_date'    => $nextPaymentDate->toDateString(), // guarda solo la fecha
                        'amount'          => $request->price,
                        'payment_method'  => 'efectivo',
                        'status'          => 'pending',
                    ]);
                }
            }

            $dates = $internetService;

            /* $this->sendW('update_plan', $user->uuid, $dates); */

            // Confirmar la transacción
            DB::commit();

            return response()->json(['status' => true, 'message' => 'Usuario actualizado exitosamente.']);
        } catch (\Exception $e) {
            // Revertir la transacción en caso de error
            DB::rollBack();
            return response()->json(['status' => false, 'message' => 'Error al actualizar el usuario.', 'error' => $e->getMessage()]);
        }
    }

    public function delete(Request $request, $id){
        DB::beginTransaction();
        try {
            // Actualizar el campo deleted_at a la fecha y hora actual
            User::whereId($id)->update(['deleted_at' => Carbon::now()]);
    
            DB::commit();
            return response()->json([
                'status' => true,
                'message' => null,
            ]);   
        } catch (Exception $e) {
            DB::rollback();
            return response()->json([
                'status' => false,
                'message' => 'Error al intentar eliminar el usuario.',
            ]);  
        }
    }

    public function restore(Request $request, $id)
    {
        DB::beginTransaction();
        try {
            // Restaurar el usuario actualizando deleted_at a null
            User::where('id', $id)->update(['deleted_at' => null]);

            DB::commit();
            return response()->json([
                'status' => true,
                'message' => 'Usuario restaurado correctamente.'
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'status' => false,
                'message' => 'Error al intentar restaurar el usuario.'
            ]);
        }
    }

    public function statusPay(Request $request, $uuid)
    {
        try {
            $user = User::whereUuid($uuid)->firstOrFail();
            $simulatedDate = Carbon::create(2025, 9, 8); // Simulación
            $cutoffDay = 15;

            $currentMonthPaymentDate = /* $simulatedDate-> */ now()->copy()->day($cutoffDay)->toDateString();

            $hasPaidThisMonth = SubscriptionPayment::whereHas('subscription', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            })
            ->where('payment_date', $currentMonthPaymentDate)
            ->where('status', 'paid')
            ->exists();

            // Obtener los pagos realizados
            $paidDates = SubscriptionPayment::whereHas('subscription', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            })
            ->where('status', 'paid')
            ->pluck('payment_date')
            ->map(fn($date) => Carbon::parse($date)->format('Y-m'));

            // Generar lista de fechas desde suscripción hasta el mes actual
            $subscriptionStart = Carbon::createFromDate($user->subscription()->min('start_date'))->startOfMonth();
            $months = [];
            $dateCursor = $subscriptionStart->copy();
            $now = /* $simulatedDate-> */ now()->copy()->startOfMonth();

            while ($dateCursor <= $now) {
                $formatted = $dateCursor->format('Y-m');
                if (!$paidDates->contains($formatted)) {
                    $months[] = [
                        'month' => $dateCursor->format('F Y'),
                        'is_current_month' => $formatted === $now->format('Y-m'),
                    ];
                }
                $dateCursor->addMonth();
            }

            // Precios
            $monthlyCost = InternetService::where('user_id', $user->id)->value('price');
            $lateFee = 100;
            $total = 0;
            $extraCharge = 0;

            foreach ($months as $month) {
                if ($month['is_current_month']) {
                    $total += $monthlyCost;
                } else {
                    $total += $monthlyCost + $lateFee;
                    $extraCharge += $lateFee;
                }
            }

            $history = SubscriptionPayment::whereHas('subscription', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            })->orderBy('payment_date', 'desc')->get();

            return response()->json([
                'status' => true,
                'hasPaidThisMonth' => $hasPaidThisMonth,
                'pending_months' => $months,
                'total_to_pay' => $total,
                'extra_charge' => $extraCharge,
                'history' => $history
            ]);
        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Error: ' . $e->getMessage(),
            ]);
        }
    }

    public function payMonth(Request $request)
    {
        DB::beginTransaction();
        try {
            $simulatedDate = Carbon::create(2025, 9, 8);
            $cutoffDay = 15;

            // Fecha de pago del mes actual
            $currentMonthDate = /* $simulatedDate-> */ now()->copy()->day($cutoffDay)->toDateString();
            $subscriptionId = $request->subscription_id;

            // Obtener todos los pagos pendientes
            $pendingPayments = SubscriptionPayment::where('subscription_id', $subscriptionId)
                ->where('status', '!=', 'paid')
                /* ->whereDate('payment_date', '<=', $simulatedDate) */
                ->get();
            if ($pendingPayments->isEmpty()) {
                return response()->json([
                    'status' => false,
                    'message' => 'No hay pagos pendientes para procesar.',
                ]);
            }

            // Actualizar todos los pagos pendientes a "paid"
            foreach ($pendingPayments as $payment) {
                $payment->update([
                    'status' => 'paid',
                    'payment_method' => 'efectivo',
                ]);
            }

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Pago registrado correctamente para ' . $pendingPayments->count() . ' mes(es).',
            ]);
        } catch (Exception $e) {
            DB::rollback();
            return response()->json([
                'status' => false,
                'message' => 'Error: ' . $e->getMessage(),
            ]);
        }
    }

    public function sendAletDiscord($subject, $uuid)
    {
        $user = User::where('uuid', $uuid)->first();

        $domain = 'skylink.infinityfreeapp.com';
        
        if($subject == 'new_user'){
            $subject = 'Nuevo usuario registrado en plataforma';
            $message = 'La cuenta de ' . $user->firstname . ' ' . $user->lastname . ' se genero de manera correcta.';
        }else{
            $subject = 'Nuevo usuario registrado en plataforma';
            $message = 'La cuenta se genero de manera correcta.';
        }
        
        $url = config('app.urldiscord');

        $client = new Client();
        $body = [
            'content' => $subject,
            'embeds' => [
                [
                    'title' => $subject,
                    'url' => "https://{$domain}",
                    'color' => 1179648,
                    'thumbnail' => [
                        'url' => 'https://skylink.infinityfreeapp.com/assets/images/logos/skylink.png'
                    ],
                    'image' => [
                        'url' => 'https://skylink.infinityfreeapp.com/assets/images/logos/skylink.png'
                    ],
                    'fields' => [
                        [
                            'name' => '',
                            'value' => $message
                        ],
                    ]
                ]
            ]
        ];

        // Envía la solicitud POST al webhook de Discord
        $response = $client->post($url, [
            'json' => $body
        ]);
    }

    public function statusPayUser(Request $request)
    {
        $searchv = $request->get('searchv', false);
        $role = $request->get('role', false);

        try {
            $users = User::with([
                'internetService:id,user_id,type,sn,ip'
            ])
            ->with(['lastPayment' => function ($query) {
                $query->select('subscription_payments.id', 'subscription_payments.subscription_id', 'subscription_payments.amount', 'subscription_payments.status', 'subscriptions.user_id')
                    ->latest('subscription_payments.payment_date');
            }])
            ->when($searchv, function($query) use ($searchv) {
                $names = explode(' ', $searchv, 2);

                if (count($names) === 2) {
                    return $query->where(function($query) use ($names) {
                        $query->where('firstname', 'LIKE', "%{$names[0]}%")
                            ->where('lastname', 'LIKE', "%{$names[1]}%");
                    });
                } else {
                    return $query->where(function($query) use ($searchv) {
                        $query->where('firstname', 'LIKE', "%{$searchv}%")
                            ->orWhere('lastname', 'LIKE', "%{$searchv}%")
                            ->orWhere('email', 'LIKE', "%{$searchv}%")
                            ->orWhere('phone', 'LIKE', "%{$searchv}%");
                    });
                }
            })
            ->whereHas('role', function($query) {
                $query->where('id', 3);
            })
            ->paginate(100);

            return response()->json([
                'status'  => true,
                'message' => null,
                'users'   => $users
            ]);

        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function login(Request $request)
    {
        // Obtener las credenciales
        $credentials = $request->only('email', 'password');

        // Buscar el operador por teléfono y cargar el tipo de grúa asociado
        $user = User::where('email', $credentials['email'])->first();
        // Verificar si se encontró el operador y si la contraseña es correcta
        if ($user && Hash::check($credentials['password'], $user->password)) {

            // Responder con los datos del operador y la descripción del tipo de grúa
            return response()->json([
                'message' => 'Login successful',
                'user' => $user,
            ]);
        }

        // Si las credenciales no son válidas
        return response()->json(['message' => 'Invalid credentials'], 401);
    }

    /* $this->sendW('update_plan', $user->uuid, $dates); */
}
