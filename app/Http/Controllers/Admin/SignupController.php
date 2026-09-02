<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SignupController extends Controller
{
    /**
     * Columns shown in the panel and exported to Excel.
     *
     * @var array<string, string>
     */
    private array $columns = [
        'id' => 'ID',
        'created_at' => 'Registered',
        'entity_type' => 'Account type',
        'company_name' => 'Company',
        'first_name' => 'First name',
        'last_name' => 'Last name',
        'email' => 'Email',
        'phone' => 'Phone',
        'country' => 'Country',
        'city' => 'City',
        'address' => 'Address',
        'messenger' => 'Messenger',
        'messenger_nickname' => 'Nickname',
        'business_model' => 'Business model',
        'campaign_targets' => 'Campaign targets',
        'verticals' => 'Verticals',
        'referral_source' => 'How they found us',
        'commentary' => 'Commentary',
    ];

    /**
     * Show all signup entries.
     */
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));

        $users = User::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    foreach (['first_name', 'last_name', 'email', 'company_name', 'country', 'city'] as $field) {
                        $q->orWhere($field, 'like', "%{$search}%");
                    }
                });
            })
            ->latest()
            ->paginate(25)
            ->withQueryString();

        return view('admin.signups', [
            'users' => $users,
            'columns' => $this->columns,
            'search' => $search,
            'total' => User::count(),
        ]);
    }

    /**
     * Export all signup entries as an Excel-compatible CSV file.
     */
    public function export(): StreamedResponse
    {
        $filename = 'oova-signups-'.now()->format('Y-m-d_His').'.csv';

        return response()->streamDownload(function () {
            $handle = fopen('php://output', 'w');

            // UTF-8 BOM so Excel renders accents/emoji correctly.
            fwrite($handle, "\xEF\xBB\xBF");

            // Header row
            fputcsv($handle, array_values($this->columns));

            User::query()->orderBy('id')->chunk(200, function ($users) use ($handle) {
                foreach ($users as $user) {
                    fputcsv($handle, $this->rowFor($user));
                }
            });

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Build a flat export row for one user.
     *
     * @return array<int, string>
     */
    private function rowFor(User $user): array
    {
        $row = [];

        foreach (array_keys($this->columns) as $key) {
            $value = $user->{$key};

            if ($key === 'campaign_targets' && is_array($value)) {
                $value = collect($value)
                    ->map(fn ($t) => ucwords(str_replace('_', ' ', $t)))
                    ->implode(', ');
            } elseif ($key === 'business_model' && filled($value)) {
                $value = ucwords(str_replace('_', ' ', $value));
            } elseif ($key === 'entity_type' && filled($value)) {
                $value = ucfirst($value);
            } elseif ($key === 'created_at' && $value) {
                $value = $value->format('Y-m-d H:i');
            }

            $row[] = (string) ($value ?? '');
        }

        return $row;
    }
}
