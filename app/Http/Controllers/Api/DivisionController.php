use App\Models\Division;
use Illuminate\Http\Request;

class DivisionController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Division::class, 'division');
    }

    /**
     * Display a listing of the resource.
     */
}
