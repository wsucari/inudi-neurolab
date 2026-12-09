@include('emails.account-action', [
    'subject'=>'Active su cuenta de INUDI NeuroLab',
    'eyebrow'=>'ACTIVACIÓN ESTUDIANTIL',
    'previewText'=>'Su cuenta estudiantil está lista para activar. Establezca su contraseña para comenzar.',
    'greeting'=>'Bienvenido(a), '.$studentName,
    'introLines'=>[
        'Su cuenta estudiantil ha sido registrada en INUDI NeuroLab.',
        'Establezca su contraseña para acceder a los laboratorios, simulaciones y actividades académicas.',
    ],
    'actionText'=>'Activar mi cuenta',
    'actionUrl'=>$activationUrl,
    'expiryLabel'=>'Un solo uso · 48 horas',
    'expiryText'=>'La activación confirma su correo y permite establecer su contraseña inicial.',
    'outroLines'=>['Si no reconoce este registro, ignore el mensaje y comuníquese con la administración.'],
    'salutation'=>'Equipo de INUDI NeuroLab',
])
