// HeyGen Avatar Guide - Feature Guide Page (ID 11)
add_filter('the_content', function($content) {
    if (!is_page(127)) return $content;

    $heygen_html = '
    <!-- HeyGen Avatar Guide Section -->
    <div id="heygen-avatar-guide" style="margin-top:60px;padding:50px 40px;background:linear-gradient(135deg,rgba(26,26,46,0.85) 0%,rgba(20,20,38,0.9) 100%);border-radius:20px;border:1px solid rgba(156,175,136,0.25);position:relative;overflow:hidden;">
        <div style="position:absolute;top:0;left:0;width:100%;height:4px;background:linear-gradient(90deg,transparent,#9CAF88,transparent);"></div>

        <div style="text-align:center;margin-bottom:50px;">
            <div style="display:inline-block;padding:6px 18px;background:rgba(156,175,136,0.15);border:1px solid rgba(156,175,136,0.3);border-radius:50px;margin-bottom:16px;">
                <span style="color:#9CAF88;font-size:13px;font-weight:600;letter-spacing:1.5px;text-transform:uppercase;">Premium Feature</span>
            </div>
            <h2 style="color:#ffffff;font-size:32px;font-weight:700;margin:12px 0 16px;line-height:1.3;">How to Create a HeyGen Avatar Video</h2>
            <p style="color:rgba(255,255,255,0.65);font-size:17px;max-width:700px;margin:0 auto;line-height:1.7;">HeyGen Avatars create premium AI video presenters with natural lip sync, gestures, and movements. Choose from professional avatars for business-quality video content.</p>
        </div>

        <div style="display:flex;gap:24px;margin-bottom:32px;align-items:flex-start;flex-wrap:wrap;">
            <div style="flex-shrink:0;width:52px;height:52px;background:linear-gradient(135deg,#9CAF88,#7a9a6a);border-radius:14px;display:flex;align-items:center;justify-content:center;">
                <span style="color:#fff;font-size:22px;font-weight:700;">1</span>
            </div>
            <div style="flex:1;min-width:250px;">
                <h3 style="color:#ffffff;font-size:22px;font-weight:600;margin:0 0 12px;">Select HeyGen Avatar Mode</h3>
                <div style="background:rgba(255,255,255,0.04);border-radius:12px;padding:20px 24px;border:1px solid rgba(255,255,255,0.06);">
                    <ul style="list-style:none;padding:0;margin:0;">
                        <li style="color:rgba(255,255,255,0.8);font-size:15px;padding:8px 0;border-bottom:1px solid rgba(255,255,255,0.05);display:flex;align-items:center;gap:10px;">
                            <span style="color:#9CAF88;font-size:14px;">&#9654;</span> Open the Avatar Creator from your dashboard
                        </li>
                        <li style="color:rgba(255,255,255,0.8);font-size:15px;padding:8px 0;border-bottom:1px solid rgba(255,255,255,0.05);display:flex;align-items:center;gap:10px;">
                            <span style="color:#9CAF88;font-size:14px;">&#9654;</span> Click the <strong style="color:#9CAF88;">&ldquo;HeyGen Avatar&rdquo;</strong> tab (middle button between Static and Talking)
                        </li>
                        <li style="color:rgba(255,255,255,0.8);font-size:15px;padding:8px 0;display:flex;align-items:center;gap:10px;">
                            <span style="color:#9CAF88;font-size:14px;">&#9654;</span> The HeyGen interface will appear with avatar and voice options
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div style="display:flex;gap:24px;margin-bottom:32px;align-items:flex-start;flex-wrap:wrap;">
            <div style="flex-shrink:0;width:52px;height:52px;background:linear-gradient(135deg,#9CAF88,#7a9a6a);border-radius:14px;display:flex;align-items:center;justify-content:center;">
                <span style="color:#fff;font-size:22px;font-weight:700;">2</span>
            </div>
            <div style="flex:1;min-width:250px;">
                <h3 style="color:#ffffff;font-size:22px;font-weight:600;margin:0 0 12px;">Choose Your Avatar</h3>
                <p style="color:rgba(255,255,255,0.6);font-size:15px;margin:0 0 16px;">Pick from 4 professional avatars:</p>
                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:14px;">
                    <div style="background:rgba(156,175,136,0.08);border:1px solid rgba(156,175,136,0.18);border-radius:12px;padding:18px 20px;">
                        <div style="font-size:18px;font-weight:600;color:#ffffff;margin-bottom:4px;">Brandon</div>
                        <div style="font-size:13px;color:rgba(255,255,255,0.55);">Professional business male (standing, front-facing)</div>
                    </div>
                    <div style="background:rgba(156,175,136,0.08);border:1px solid rgba(156,175,136,0.18);border-radius:12px;padding:18px 20px;">
                        <div style="font-size:18px;font-weight:600;color:#ffffff;margin-bottom:4px;">Anna</div>
                        <div style="font-size:13px;color:rgba(255,255,255,0.55);">Professional business female</div>
                    </div>
                    <div style="background:rgba(156,175,136,0.08);border:1px solid rgba(156,175,136,0.18);border-radius:12px;padding:18px 20px;">
                        <div style="font-size:18px;font-weight:600;color:#ffffff;margin-bottom:4px;">Josh</div>
                        <div style="font-size:13px;color:rgba(255,255,255,0.55);">Casual male presenter</div>
                    </div>
                    <div style="background:rgba(156,175,136,0.08);border:1px solid rgba(156,175,136,0.18);border-radius:12px;padding:18px 20px;">
                        <div style="font-size:18px;font-weight:600;color:#ffffff;margin-bottom:4px;">Sophia</div>
                        <div style="font-size:13px;color:rgba(255,255,255,0.55);">Casual sitting female</div>
                    </div>
                </div>
                <p style="color:rgba(255,255,255,0.5);font-size:13px;margin:12px 0 0;font-style:italic;">Click on the avatar card to select it (it will highlight with a green border)</p>
            </div>
        </div>

        <div style="display:flex;gap:24px;margin-bottom:32px;align-items:flex-start;flex-wrap:wrap;">
            <div style="flex-shrink:0;width:52px;height:52px;background:linear-gradient(135deg,#9CAF88,#7a9a6a);border-radius:14px;display:flex;align-items:center;justify-content:center;">
                <span style="color:#fff;font-size:22px;font-weight:700;">3</span>
            </div>
            <div style="flex:1;min-width:250px;">
                <h3 style="color:#ffffff;font-size:22px;font-weight:600;margin:0 0 12px;">Select a Voice</h3>
                <p style="color:rgba(255,255,255,0.6);font-size:15px;margin:0 0 16px;">Choose from 3 natural-sounding voices:</p>
                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:14px;">
                    <div style="background:rgba(156,175,136,0.08);border:1px solid rgba(156,175,136,0.18);border-radius:12px;padding:18px 20px;">
                        <div style="font-size:17px;font-weight:600;color:#ffffff;margin-bottom:4px;">Confident Connor</div>
                        <div style="font-size:13px;color:rgba(255,255,255,0.55);">Professional, clear delivery</div>
                    </div>
                    <div style="background:rgba(156,175,136,0.08);border:1px solid rgba(156,175,136,0.18);border-radius:12px;padding:18px 20px;">
                        <div style="font-size:17px;font-weight:600;color:#ffffff;margin-bottom:4px;">Friendly Fiona</div>
                        <div style="font-size:13px;color:rgba(255,255,255,0.55);">Warm, conversational tone</div>
                    </div>
                    <div style="background:rgba(156,175,136,0.08);border:1px solid rgba(156,175,136,0.18);border-radius:12px;padding:18px 20px;">
                        <div style="font-size:17px;font-weight:600;color:#ffffff;margin-bottom:4px;">Energetic Eric</div>
                        <div style="font-size:13px;color:rgba(255,255,255,0.55);">Upbeat, dynamic presentation</div>
                    </div>
                </div>
                <p style="color:rgba(255,255,255,0.5);font-size:13px;margin:12px 0 0;font-style:italic;">Click on the voice card to select it</p>
            </div>
        </div>

        <div style="display:flex;gap:24px;margin-bottom:32px;align-items:flex-start;flex-wrap:wrap;">
            <div style="flex-shrink:0;width:52px;height:52px;background:linear-gradient(135deg,#9CAF88,#7a9a6a);border-radius:14px;display:flex;align-items:center;justify-content:center;">
                <span style="color:#fff;font-size:22px;font-weight:700;">4</span>
            </div>
            <div style="flex:1;min-width:250px;">
                <h3 style="color:#ffffff;font-size:22px;font-weight:600;margin:0 0 12px;">Write Your Script</h3>
                <div style="background:rgba(255,255,255,0.04);border-radius:12px;padding:20px 24px;border:1px solid rgba(255,255,255,0.06);">
                    <p style="color:rgba(255,255,255,0.8);font-size:15px;margin:0 0 14px;">Type your script in the text area (up to 3000 characters)</p>
                    <div style="font-size:14px;font-weight:600;color:#9CAF88;margin-bottom:10px;">Tips for better results:</div>
                    <ul style="list-style:none;padding:0;margin:0;">
                        <li style="color:rgba(255,255,255,0.7);font-size:14px;padding:6px 0;display:flex;align-items:center;gap:10px;">
                            <span style="color:#9CAF88;font-size:10px;">&#9679;</span> Use natural, conversational language
                        </li>
                        <li style="color:rgba(255,255,255,0.7);font-size:14px;padding:6px 0;display:flex;align-items:center;gap:10px;">
                            <span style="color:#9CAF88;font-size:10px;">&#9679;</span> Add pauses with commas and periods
                        </li>
                        <li style="color:rgba(255,255,255,0.7);font-size:14px;padding:6px 0;display:flex;align-items:center;gap:10px;">
                            <span style="color:#9CAF88;font-size:10px;">&#9679;</span> Keep sentences clear and concise
                        </li>
                        <li style="color:rgba(255,255,255,0.7);font-size:14px;padding:6px 0;display:flex;align-items:center;gap:10px;">
                            <span style="color:#9CAF88;font-size:10px;">&#9679;</span> Aim for 100-200 words for 1-2 minute videos
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div style="display:flex;gap:24px;margin-bottom:48px;align-items:flex-start;flex-wrap:wrap;">
            <div style="flex-shrink:0;width:52px;height:52px;background:linear-gradient(135deg,#9CAF88,#7a9a6a);border-radius:14px;display:flex;align-items:center;justify-content:center;">
                <span style="color:#fff;font-size:22px;font-weight:700;">5</span>
            </div>
            <div style="flex:1;min-width:250px;">
                <h3 style="color:#ffffff;font-size:22px;font-weight:600;margin:0 0 12px;">Generate &amp; Download</h3>
                <div style="background:rgba(255,255,255,0.04);border-radius:12px;padding:20px 24px;border:1px solid rgba(255,255,255,0.06);">
                    <ul style="list-style:none;padding:0;margin:0;">
                        <li style="color:rgba(255,255,255,0.8);font-size:15px;padding:8px 0;border-bottom:1px solid rgba(255,255,255,0.05);display:flex;align-items:center;gap:10px;">
                            <span style="color:#9CAF88;font-size:14px;">&#9654;</span> Click <strong style="color:#9CAF88;">&ldquo;Generate HeyGen Video&rdquo;</strong>
                        </li>
                        <li style="color:rgba(255,255,255,0.8);font-size:15px;padding:8px 0;border-bottom:1px solid rgba(255,255,255,0.05);display:flex;align-items:center;gap:10px;">
                            <span style="color:#9CAF88;font-size:14px;">&#9654;</span> The video takes 2-5 minutes to process
                        </li>
                        <li style="color:rgba(255,255,255,0.8);font-size:15px;padding:8px 0;border-bottom:1px solid rgba(255,255,255,0.05);display:flex;align-items:center;gap:10px;">
                            <span style="color:#9CAF88;font-size:14px;">&#9654;</span> A progress indicator shows while processing
                        </li>
                        <li style="color:rgba(255,255,255,0.8);font-size:15px;padding:8px 0;border-bottom:1px solid rgba(255,255,255,0.05);display:flex;align-items:center;gap:10px;">
                            <span style="color:#9CAF88;font-size:14px;">&#9654;</span> Once complete, preview the video directly on the page
                        </li>
                        <li style="color:rgba(255,255,255,0.8);font-size:15px;padding:8px 0;border-bottom:1px solid rgba(255,255,255,0.05);display:flex;align-items:center;gap:10px;">
                            <span style="color:#9CAF88;font-size:14px;">&#9654;</span> Click <strong style="color:#9CAF88;">&ldquo;Download Video&rdquo;</strong> to save the HD 1280x720 MP4 file
                        </li>
                        <li style="color:rgba(255,255,255,0.8);font-size:15px;padding:8px 0;display:flex;align-items:center;gap:10px;">
                            <span style="color:#9CAF88;font-size:14px;">&#9654;</span> <strong>Cost:</strong> 15 credits per video
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div style="height:1px;background:linear-gradient(90deg,transparent,rgba(156,175,136,0.3),transparent);margin:10px 0 48px;"></div>

        <div style="text-align:center;margin-bottom:40px;">
            <div style="display:inline-block;padding:6px 18px;background:rgba(156,175,136,0.15);border:1px solid rgba(156,175,136,0.3);border-radius:50px;margin-bottom:16px;">
                <span style="color:#9CAF88;font-size:13px;font-weight:600;letter-spacing:1.5px;text-transform:uppercase;">Case Study</span>
            </div>
            <h2 style="color:#ffffff;font-size:28px;font-weight:700;margin:12px 0 16px;line-height:1.3;">How We Created the Brandon Academy Videos</h2>
            <p style="color:rgba(255,255,255,0.6);font-size:16px;max-width:650px;margin:0 auto;">This is how the Brandon tutor videos for WavesAI Academy were generated:</p>
        </div>

        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:18px;margin-bottom:36px;">
            <div style="background:rgba(156,175,136,0.06);border:1px solid rgba(156,175,136,0.15);border-radius:14px;padding:22px 24px;">
                <div style="display:flex;align-items:center;gap:12px;margin-bottom:10px;">
                    <div style="width:32px;height:32px;background:rgba(156,175,136,0.2);border-radius:8px;display:flex;align-items:center;justify-content:center;color:#9CAF88;font-weight:700;font-size:14px;">1</div>
                    <div style="color:#9CAF88;font-size:14px;font-weight:600;">Script Preparation</div>
                </div>
                <p style="color:rgba(255,255,255,0.7);font-size:14px;margin:0;line-height:1.6;">Each lesson module was scripted with clear, educational content covering AI business topics.</p>
            </div>
            <div style="background:rgba(156,175,136,0.06);border:1px solid rgba(156,175,136,0.15);border-radius:14px;padding:22px 24px;">
                <div style="display:flex;align-items:center;gap:12px;margin-bottom:10px;">
                    <div style="width:32px;height:32px;background:rgba(156,175,136,0.2);border-radius:8px;display:flex;align-items:center;justify-content:center;color:#9CAF88;font-weight:700;font-size:14px;">2</div>
                    <div style="color:#9CAF88;font-size:14px;font-weight:600;">Avatar Selection</div>
                </div>
                <p style="color:rgba(255,255,255,0.7);font-size:14px;margin:0;line-height:1.6;">Brandon (Brandon_Business_Standing_Front_public) - Professional business male in standing position.</p>
            </div>
            <div style="background:rgba(156,175,136,0.06);border:1px solid rgba(156,175,136,0.15);border-radius:14px;padding:22px 24px;">
                <div style="display:flex;align-items:center;gap:12px;margin-bottom:10px;">
                    <div style="width:32px;height:32px;background:rgba(156,175,136,0.2);border-radius:8px;display:flex;align-items:center;justify-content:center;color:#9CAF88;font-weight:700;font-size:14px;">3</div>
                    <div style="color:#9CAF88;font-size:14px;font-weight:600;">Voice Selection</div>
                </div>
                <p style="color:rgba(255,255,255,0.7);font-size:14px;margin:0;line-height:1.6;">Confident Connor (voice ID: f0e85b...57b) - Clear, professional delivery.</p>
            </div>
            <div style="background:rgba(156,175,136,0.06);border:1px solid rgba(156,175,136,0.15);border-radius:14px;padding:22px 24px;">
                <div style="display:flex;align-items:center;gap:12px;margin-bottom:10px;">
                    <div style="width:32px;height:32px;background:rgba(156,175,136,0.2);border-radius:8px;display:flex;align-items:center;justify-content:center;color:#9CAF88;font-weight:700;font-size:14px;">4</div>
                    <div style="color:#9CAF88;font-size:14px;font-weight:600;">Video Generation</div>
                </div>
                <p style="color:rgba(255,255,255,0.7);font-size:14px;margin:0;line-height:1.6;">Each script was sent to HeyGen API v2, generating HD 1280x720 videos with natural lip sync.</p>
            </div>
            <div style="background:rgba(156,175,136,0.06);border:1px solid rgba(156,175,136,0.15);border-radius:14px;padding:22px 24px;">
                <div style="display:flex;align-items:center;gap:12px;margin-bottom:10px;">
                    <div style="width:32px;height:32px;background:rgba(156,175,136,0.2);border-radius:8px;display:flex;align-items:center;justify-content:center;color:#9CAF88;font-weight:700;font-size:14px;">5</div>
                    <div style="color:#9CAF88;font-size:14px;font-weight:600;">LMS Integration</div>
                </div>
                <p style="color:rgba(255,255,255,0.7);font-size:14px;margin:0;line-height:1.6;">Videos embedded into WavesAI Academy (wavesaiacademy.com) using Tutor LMS.</p>
            </div>
            <div style="background:rgba(156,175,136,0.06);border:1px solid rgba(156,175,136,0.15);border-radius:14px;padding:22px 24px;">
                <div style="display:flex;align-items:center;gap:12px;margin-bottom:10px;">
                    <div style="width:32px;height:32px;background:rgba(156,175,136,0.2);border-radius:8px;display:flex;align-items:center;justify-content:center;color:#9CAF88;font-weight:700;font-size:14px;">6</div>
                    <div style="color:#9CAF88;font-size:14px;font-weight:600;">Scale</div>
                </div>
                <p style="color:rgba(255,255,255,0.7);font-size:14px;margin:0;line-height:1.6;"><strong style="color:#9CAF88;">52 lessons</strong> across <strong style="color:#9CAF88;">8 modules</strong>, all featuring Brandon as the AI tutor.</p>
            </div>
        </div>

        <div style="background:linear-gradient(135deg,rgba(156,175,136,0.1) 0%,rgba(156,175,136,0.05) 100%);border:1px solid rgba(156,175,136,0.2);border-radius:16px;padding:28px 32px;">
            <h3 style="color:#9CAF88;font-size:20px;font-weight:600;margin:0 0 18px;">Tips for Creating Your Own Course Videos</h3>
            <ul style="list-style:none;padding:0;margin:0;">
                <li style="color:rgba(255,255,255,0.8);font-size:15px;padding:10px 0;border-bottom:1px solid rgba(255,255,255,0.06);display:flex;align-items:flex-start;gap:12px;">
                    <span style="color:#9CAF88;font-size:10px;margin-top:6px;flex-shrink:0;">&#9679;</span>
                    <span>Write scripts of <strong style="color:#ffffff;">200-400 words</strong> per lesson (1-3 minute videos)</span>
                </li>
                <li style="color:rgba(255,255,255,0.8);font-size:15px;padding:10px 0;border-bottom:1px solid rgba(255,255,255,0.06);display:flex;align-items:flex-start;gap:12px;">
                    <span style="color:#9CAF88;font-size:10px;margin-top:6px;flex-shrink:0;">&#9679;</span>
                    <span>Use <strong style="color:#ffffff;">Brandon</strong> for consistency across a course series</span>
                </li>
                <li style="color:rgba(255,255,255,0.8);font-size:15px;padding:10px 0;border-bottom:1px solid rgba(255,255,255,0.06);display:flex;align-items:flex-start;gap:12px;">
                    <span style="color:#9CAF88;font-size:10px;margin-top:6px;flex-shrink:0;">&#9679;</span>
                    <span>Add natural pauses with punctuation for better delivery</span>
                </li>
                <li style="color:rgba(255,255,255,0.8);font-size:15px;padding:10px 0;border-bottom:1px solid rgba(255,255,255,0.06);display:flex;align-items:flex-start;gap:12px;">
                    <span style="color:#9CAF88;font-size:10px;margin-top:6px;flex-shrink:0;">&#9679;</span>
                    <span>Review and download each video before moving to the next</span>
                </li>
                <li style="color:rgba(255,255,255,0.8);font-size:15px;padding:10px 0;display:flex;align-items:flex-start;gap:12px;">
                    <span style="color:#9CAF88;font-size:10px;margin-top:6px;flex-shrink:0;">&#9679;</span>
                    <span>Consider using the <strong style="color:#ffffff;">same voice</strong> throughout a course for continuity</span>
                </li>
            </ul>
        </div>
    </div>';

    return $content . $heygen_html;
}, 20);
