<?php

$file = 'resources/views/livewire/dashboard-manager.blade.php';
$content = file_get_contents($file);

// Add $students->links()
$content = str_replace('</table>
                        </div>
                    </div>

                    <div class="p-6 bg-white rounded-[2rem] border border-slate-100 shadow-sm col-span-1 xl:col-span-1">', 
                    '</table>
                        </div>
                        <div class="mt-4 px-2">{{ $students->links() }}</div>
                    </div>

                    <div class="p-6 bg-white rounded-[2rem] border border-slate-100 shadow-sm col-span-1 xl:col-span-1">', $content);

// Add $pendingSubmissions->links()
$content = str_replace('</tbody>
                            </table>
                        </div>
                    </div>
                </div>',
                '</tbody>
                            </table>
                        </div>
                        <div class="mt-4 px-2">{{ $pendingSubmissions->links() }}</div>
                    </div>
                </div>', $content);

// Add $pendingSkills->links()
$content = preg_replace('/(<\/table>\s*<\/div>\s*<\/div>\s*<div class="p-6 bg-white rounded-\[2rem\] border border-slate-100 shadow-sm">)/s', "</table>\n                        </div>\n                        <div class=\"mt-4 px-2\">{{ \$pendingSkills->links() }}</div>\n                    </div>\n\n                    <div class=\"p-6 bg-white rounded-[2rem] border border-slate-100 shadow-sm\">", $content, 1);

// Add $allClaims->links()
$content = preg_replace('/(<\/table>\s*<\/div>\s*<\/div>\s*<div class="p-6 bg-white rounded-\[2rem\] border border-slate-100 shadow-sm">\s*<h3 class="text-lg font-bold text-\[#1e255e\] mb-6">Katalog Hadiah Aktif<\/h3>)/s', "</table>\n                        </div>\n                        <div class=\"mt-4 px-2\">{{ \$allClaims->links() }}</div>\n                    </div>\n\n                    <div class=\"p-6 bg-white rounded-[2rem] border border-slate-100 shadow-sm\">\n                        <h3 class=\"text-lg font-bold text-[#1e255e] mb-6\">Katalog Hadiah Aktif</h3>", $content, 1);

// Add $mySubmissions->links()
$content = str_replace('</tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        @endif', '</tbody>
                            </table>
                        </div>
                        <div class="mt-4 px-2">{{ $mySubmissions->links() }}</div>
                    </div>
                </div>
            </div>
        @endif', $content);

// Add $leaderboard->links()
$content = str_replace('                    </div>
                @endforeach
            </div>
        </div>
    @endif', '                    </div>
                @endforeach
            </div>
            <div class="mt-8">{{ $leaderboard->links() }}</div>
        </div>
    @endif', $content);

// Add $opportunities->links()
$content = str_replace('                    @endforelse
                </div>
            </div>', '                    @endforelse
                </div>
                <div class="mt-6">{{ $opportunities->links() }}</div>
            </div>', $content);
            
// Add $rewards->links()
$content = str_replace('                @empty
                    <div class="col-span-3 text-center text-slate-400 italic py-12">Belum ada reward terdaftar dalam katalog.</div>
                @endforelse
            </div>
        @endif
    @endif', '                @empty
                    <div class="col-span-3 text-center text-slate-400 italic py-12">Belum ada reward terdaftar dalam katalog.</div>
                @endforelse
            </div>
            <div class="mt-6">{{ $rewards->links() }}</div>
        @endif
    @endif', $content);


file_put_contents($file, $content);
echo "Added links to view";
