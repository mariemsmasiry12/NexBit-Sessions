بعد فك الباقة:
1) في app/Models/User.php أضيفي:
   use App\Models\Concerns\BelongsToInstitution;
   use App\Models\Concerns\HasRole;
   وجوه الكلاس:  use BelongsToInstitution, HasRole;
   (لو فيه use HasFactory, Notifiable خليهم وضيفي دول معاهم)
2) php artisan test
