<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class PortofolioController extends Controller
{
    public function index()
    {
        $profile = Profile::first();
        $skills = Skill::orderBy('sort_order')->get()->groupBy('category');
        $githubStats = $this->getGithubStats();

        // Ambil data project secara real-time dari GitHub API, fallback ke database lokal jika offline
        $projects = $this->getGithubProjects();
        if (empty($projects)) {
            $dbProjects = Project::orderBy('sort_order')->orderBy('created_at', 'desc')->get();
            $projects = [];
            foreach ($dbProjects as $p) {
                $projects[] = [
                    'title' => $p->title,
                    'description' => $p->short_description ?? $p->description,
                    'category' => $p->category,
                    'tags' => $p->tags ?? [],
                    'live_url' => $p->live_url,
                    'repo_url' => $p->repo_url,
                    'is_featured' => $p->is_featured,
                    'thumbnail' => $p->thumbnail,
                    'stars' => 0,
                ];
            }
        }

        // Filter featured projects dari data terpadu
        $featuredProjects = array_filter($projects, function ($p) {
            return $p['is_featured'] ?? false;
        });

        return view('portfolio.index', compact('profile', 'projects', 'featuredProjects', 'skills', 'githubStats'));
    }

    public function contact(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string|max:5000',
        ]);

        \App\Models\Contact::create($validated);

        return back()->with('success', 'Pesan kamu sudah terkirim! Saya akan merespon secepatnya.');
    }

    private function getGithubStats()
    {
        return Cache::remember('github_stats', now()->addHours(6), function () {
            $stats = [
                'total_repos' => 33,
                'followers' => 8,
                'accounts' => [
                    [
                        'username' => 'gempurbudianarki',
                        'repos' => 21,
                        'followers' => 7,
                        'url' => 'https://github.com/gempurbudianarki',
                    ],
                    [
                        'username' => 'budigempur51-source',
                        'repos' => 12,
                        'followers' => 1,
                        'url' => 'https://github.com/budigempur51-source',
                    ],
                ],
            ];

            try {
                $response = Http::withHeaders(['Accept' => 'application/vnd.github.v3+json'])
                    ->timeout(5)
                    ->get('https://api.github.com/users/gempurbudianarki');

                if ($response->successful()) {
                    $data = $response->json();
                    $stats['accounts'][0]['repos'] = $data['public_repos'] ?? 21;
                    $stats['accounts'][0]['followers'] = $data['followers'] ?? 7;
                }

                $response2 = Http::withHeaders(['Accept' => 'application/vnd.github.v3+json'])
                    ->timeout(5)
                    ->get('https://api.github.com/users/budigempur51-source');

                if ($response2->successful()) {
                    $data2 = $response2->json();
                    $stats['accounts'][1]['repos'] = $data2['public_repos'] ?? 12;
                    $stats['accounts'][1]['followers'] = $data2['followers'] ?? 1;
                }

                $stats['total_repos'] = $stats['accounts'][0]['repos'] + $stats['accounts'][1]['repos'];
                $stats['followers'] = $stats['accounts'][0]['followers'] + $stats['accounts'][1]['followers'];
            } catch (\Exception $e) {
                try {
                    $response = Http::withOptions(['verify' => false])
                        ->withHeaders(['Accept' => 'application/vnd.github.v3+json'])
                        ->timeout(5)
                        ->get('https://api.github.com/users/gempurbudianarki');

                    if ($response->successful()) {
                        $data = $response->json();
                        $stats['accounts'][0]['repos'] = $data['public_repos'] ?? 21;
                        $stats['accounts'][0]['followers'] = $data['followers'] ?? 7;
                    }

                    $response2 = Http::withOptions(['verify' => false])
                        ->withHeaders(['Accept' => 'application/vnd.github.v3+json'])
                        ->timeout(5)
                        ->get('https://api.github.com/users/budigempur51-source');

                    if ($response2->successful()) {
                        $data2 = $response2->json();
                        $stats['accounts'][1]['repos'] = $data2['public_repos'] ?? 12;
                        $stats['accounts'][1]['followers'] = $data2['followers'] ?? 1;
                    }

                    $stats['total_repos'] = $stats['accounts'][0]['repos'] + $stats['accounts'][1]['repos'];
                    $stats['followers'] = $stats['accounts'][0]['followers'] + $stats['accounts'][1]['followers'];
                } catch (\Exception $ex) {
                    // Fallback data
                }
            }

            return $stats;
        });
    }

    private function getGithubProjects()
    {
        return Cache::remember('github_projects', now()->addHours(6), function () {
            $repos = [];
            $accounts = ['gempurbudianarki', 'budigempur51-source'];
            
            foreach ($accounts as $account) {
                try {
                    $response = Http::withHeaders(['Accept' => 'application/vnd.github.v3+json'])
                        ->timeout(8)
                        ->get("https://api.github.com/users/{$account}/repos?per_page=100");
                    
                    if ($response->successful()) {
                        $userRepos = $response->json();
                        if (is_array($userRepos)) {
                            foreach ($userRepos as $repo) {
                                // Lewati repository fork untuk menampilkan karya asli
                                if ($repo['fork'] ?? false) continue;
                                
                                $repos[] = [
                                    'title' => $this->cleanTitle($repo['name']),
                                    'description' => $repo['description'] ?? 'Original project hosted on GitHub.',
                                    'category' => $this->determineCategory($repo['language'] ?? '', $repo['name']),
                                    'tags' => !empty($repo['topics']) ? $repo['topics'] : ($repo['language'] ? [$repo['language']] : ['Open Source']),
                                    'live_url' => $repo['homepage'] ?? null,
                                    'repo_url' => $repo['html_url'],
                                    'is_featured' => ($repo['stargazers_count'] > 0 || ($repo['forks_count'] ?? 0) > 0),
                                    'pushed_at' => $repo['pushed_at'] ?? $repo['updated_at'],
                                    'stars' => $repo['stargazers_count'] ?? 0,
                                ];
                            }
                        }
                    }
                } catch (\Exception $e) {
                    try {
                        $response = Http::withOptions(['verify' => false])
                            ->withHeaders(['Accept' => 'application/vnd.github.v3+json'])
                            ->timeout(8)
                            ->get("https://api.github.com/users/{$account}/repos?per_page=100");
                        
                        if ($response->successful()) {
                            $userRepos = $response->json();
                            if (is_array($userRepos)) {
                                foreach ($userRepos as $repo) {
                                    if ($repo['fork'] ?? false) continue;
                                    
                                    $repos[] = [
                                        'title' => $this->cleanTitle($repo['name']),
                                        'description' => $repo['description'] ?? 'Original project hosted on GitHub.',
                                        'category' => $this->determineCategory($repo['language'] ?? '', $repo['name']),
                                        'tags' => !empty($repo['topics']) ? $repo['topics'] : ($repo['language'] ? [$repo['language']] : ['Open Source']),
                                        'live_url' => $repo['homepage'] ?? null,
                                        'repo_url' => $repo['html_url'],
                                        'is_featured' => ($repo['stargazers_count'] > 0),
                                        'pushed_at' => $repo['pushed_at'] ?? $repo['updated_at'],
                                        'stars' => $repo['stargazers_count'] ?? 0,
                                    ];
                                }
                            }
                        }
                    } catch (\Exception $ex) {
                        // Fail silently
                    }
                }
            }
            
            // Urutkan project berdasarkan tanggal push terbaru (pushed_at desc)
            usort($repos, function ($a, $b) {
                return strcmp($b['pushed_at'], $a['pushed_at']);
            });
            
            return $repos;
        });
    }

    private function cleanTitle($name)
    {
        return ucwords(str_replace(['-', '_'], ' ', $name));
    }

    private function determineCategory($language, $name)
    {
        $nameLower = strtolower($name);
        $langLower = strtolower($language);
        
        if (str_contains($nameLower, 'cyber') || str_contains($nameLower, 'security') || str_contains($nameLower, 'bounty') || str_contains($nameLower, 'saiber') || str_contains($nameLower, 'recon')) {
            return 'Cybersecurity';
        }
        if (str_contains($nameLower, 'bot') || str_contains($nameLower, 'ai') || str_contains($nameLower, 'ml') || str_contains($nameLower, 'face') || str_contains($nameLower, 'detection') || str_contains($nameLower, 'recognition') || str_contains($nameLower, 'learning') || str_contains($nameLower, 'model')) {
            return 'AI/ML';
        }
        if (str_contains($nameLower, 'trade') || str_contains($nameLower, 'trading') || str_contains($nameLower, 'risk') || str_contains($nameLower, 'fintech')) {
            return 'Fintech';
        }
        if ($langLower === 'php' || $langLower === 'blade' || str_contains($nameLower, 'web') || str_contains($nameLower, 'voting') || str_contains($nameLower, 'biling')) {
            return 'Web App';
        }
        
        return $language ?: 'Project';
    }
}
