<?php
namespace App\Http\Controllers;

use App\Models\Celebration;
use App\Models\CelebrationMessage;
use App\Models\CelebrationPhoto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CelebrationsController extends Controller
{
    /**
     * Display a listing of all celebrations
     */
    public function index()
    {
        $celebrations = Celebration::withCount('photos', 'messages')
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        $totalCelebrations    = Celebration::count();
        $activeCelebrations   = Celebration::active()->count();
        $featuredCelebrations = Celebration::featured()->count();

        return view('celebration.index', compact('celebrations', 'totalCelebrations', 'activeCelebrations', 'featuredCelebrations'));
    }

    /**
     * Show the form for creating a new celebration
     */
    public function create()
    {
        // Get celebration types and icons dynamically from the model
        $celebrationTypes = Celebration::getCelebrationTypeLabels();
        $icons            = Celebration::getAvailableIcons();

        return view('celebration.create', compact('celebrationTypes', 'icons'));
    }

    /**
     * Store a newly created celebration
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'                 => 'required|string|max:255',
            'subtitle'              => 'nullable|string|max:255',
            'celebration_type'      => 'required|in:birthday,anniversary,valentine,wedding,engagement,graduation,promotion,baby_shower,retirement,mother_day,father_day,christmas,new_year,other',
            'lock_message'          => 'required|string|max:255',
            // 'love_message'          => 'required|string',
            // 'yes_message'           => 'required|string',
            // 'no_message'            => 'required|string',
            'icon'                  => 'required|string',
            'primary_color'         => 'required|string',
            'secondary_color'       => 'required|string',
            'recipient_name'        => 'nullable|string|max:255',
            'sender_name'           => 'nullable|string|max:255',
            'special_date'          => 'nullable|date',
            'personal_message'      => 'nullable|string',
            'is_password_protected' => 'nullable|boolean',
            'password'              => 'nullable|string|max:255',
            'love_zone_title'       => 'nullable|string|max:255',
            'love_zone_message'     => 'nullable|string',
            'love_zone_quote'       => 'nullable|string',
            'music_title'           => 'nullable|string|max:255',
            'music_list'            => 'nullable|string',
            'gallery_title'         => 'nullable|string|max:255',
            'main_message'          => 'nullable|string',
            'button_text'           => 'nullable|string|max:255',
            'love_statement'        => 'nullable|string|max:255',
            'closing_message'       => 'nullable|string',
            'footer_message'        => 'nullable|string|max:255',
            'is_active'             => 'nullable|boolean',
            'is_featured'           => 'nullable|boolean',
        ]);

        $validated['love_message']= '-';
        $validated['yes_message']= '-';
        $validated['no_message']= '-';

        $celebration = Celebration::create($validated);

        return redirect()->route('celebration.show', $celebration->id)
            ->with('success', 'Celebration created successfully! 💕');
    }

    /**
     * Display the specified celebration
     */
    public function show(Celebration $celebration)
    {
        $celebration->load('photos', 'messages');
        return view('celebration.show', compact('celebration'));
    }

    /**
     * Show the form for editing the celebration
     */
    public function edit(Celebration $celebration)
    {
        // Get celebration types and icons dynamically from the model
        $celebrationTypes = Celebration::getCelebrationTypeLabels();
        $icons            = Celebration::getAvailableIcons();

        $celebration->load('photos', 'messages');
        return view('celebration.edit', compact('celebration', 'celebrationTypes', 'icons'));
    }

    /**
     * Update the specified celebration
     */
    public function update(Request $request, Celebration $celebration)
    {
        $validated = $request->validate([
            'title'                 => 'required|string|max:255',
            'subtitle'              => 'nullable|string|max:255',
            'celebration_type'      => 'required|in:birthday,anniversary,valentine,wedding,engagement,graduation,promotion,baby_shower,retirement,mother_day,father_day,christmas,new_year,other',
            'lock_message'          => 'required|string|max:255',
            'love_message'          => 'required|string',
            'yes_message'           => 'required|string',
            'no_message'            => 'required|string',
            'icon'                  => 'required|string',
            'primary_color'         => 'required|string',
            'secondary_color'       => 'required|string',
            'recipient_name'        => 'nullable|string|max:255',
            'sender_name'           => 'nullable|string|max:255',
            'special_date'          => 'nullable|date',
            'personal_message'      => 'nullable|string',
            'is_password_protected' => 'nullable|boolean',
            'password'              => 'nullable|string|max:255',
            'love_zone_title'       => 'nullable|string|max:255',
            'love_zone_message'     => 'nullable|string',
            'love_zone_quote'       => 'nullable|string',
            'music_title'           => 'nullable|string|max:255',
            'music_list'            => 'nullable|string',
            'gallery_title'         => 'nullable|string|max:255',
            'main_message'          => 'nullable|string',
            'button_text'           => 'nullable|string|max:255',
            'love_statement'        => 'nullable|string|max:255',
            'closing_message'       => 'nullable|string',
            'footer_message'        => 'nullable|string|max:255',
            'is_active'             => 'nullable|boolean',
            'is_featured'           => 'nullable|boolean',
        ]);

        $celebration->update($validated);

        return redirect()->route('celebration.show', $celebration->id)
            ->with('success', 'Celebration updated successfully! ✨');
    }

    /**
     * Delete the celebration
     */
    public function destroy(Celebration $celebration)
    {
        $celebration->delete();

        return redirect()->route('celebration.index')
            ->with('success', 'Celebration moved to trash! 🗑️');
    }

    /**
     * Add a photo to celebration
     */
    public function addPhoto(Request $request, Celebration $celebration)
    {
        $validated = $request->validate([
            'photo_type' => 'required|in:upload,url',
            // 'photo_file' => 'required_if:photo_type,upload|image|mimes:jpeg,png,jpg,gif|max:5120',
            // 'photo_url' => 'required_if:photo_type,url|url',
            'caption'    => 'nullable|string|max:255',
        ]);

        $photoData = [
            'celebration_id' => $celebration->id,
            'caption'        => $validated['caption'] ?? null,
            'order'          => $celebration->photos()->count() + 1,
        ];

        if ($request->hasFile('photo_file')) {
            $path                    = $request->file('photo_file')->store('celebration_photos', 'public');
            $photoData['photo_path'] = $path;
        } elseif (! empty($validated['photo_url'])) {
            $photoData['photo_url'] = $validated['photo_url'];
        }

        CelebrationPhoto::create($photoData);

        return back()->with('success', 'Photo added successfully! 📸');
    }

    /**
     * Delete a photo
     */
    public function deletePhoto(CelebrationPhoto $photo)
    {
        $celebrationId = $photo->celebration_id;

        if ($photo->photo_path && Storage::disk('public')->exists($photo->photo_path)) {
            Storage::disk('public')->delete($photo->photo_path);
        }

        $photo->delete();

        return back()->with('success', 'Photo deleted successfully! 🗑️');
    }

    /**
     * Add a custom message variation
     */
    public function addMessage(Request $request, Celebration $celebration)
    {
        $validated = $request->validate([
            'message_type' => 'required|in:title,body,custom',
            'message_text' => 'required|string',
            'emoji'        => 'nullable|string|max:10',
        ]);

        $validated['celebration_id'] = $celebration->id;
        $validated['order']          = $celebration->messages()->count() + 1;

        CelebrationMessage::create($validated);

        return back()->with('success', 'Message variation added! 💬');
    }

    /**
     * Delete a message
     */
    public function deleteMessage(CelebrationMessage $message)
    {
        $message->delete();
        return back()->with('success', 'Message deleted! 🗑️');
    }

    /**
     * Get default values for a celebration type (AJAX)
     */
    public function getDefaults($type)
    {
        $defaults = Celebration::getDefaults($type);
        return response()->json($defaults);
    }

    /**
     * Show public celebration display (showing page)
     */
    public function publicDisplay($type)
    {
        // Validate celebration type
        $validTypes = array_keys(Celebration::getCelebrationTypeLabels());
        if (! in_array($type, $validTypes)) {
            abort(404);
        }

        return view('public.display');
    }

    /**
     * Show public celebration creation form
     */
    public function publicCreate($type)
    {
        // Validate celebration type
        $validTypes = array_keys(Celebration::getCelebrationTypeLabels());
        if (! in_array($type, $validTypes)) {
            abort(404);
        }

        // Get defaults for this type
        $defaults        = Celebration::getDefaults($type);
        $celebrationType = $type;
        $typeLabel       = Celebration::getCelebrationTypeLabels()[$type];

        return view('public.create', compact('defaults', 'celebrationType', 'typeLabel'));
    }

    /**
     * Store a newly created celebration from public form
     */
    public function publicStore(Request $request, $type)
    {
        // Validate celebration type
        $validTypes = array_keys(Celebration::getCelebrationTypeLabels());
        if (! in_array($type, $validTypes)) {
            abort(404);
        }

        $validated = $request->validate([
            'title'            => 'required|string|max:255',
            'love_message'     => 'required|string',
            'yes_message'      => 'required|string',
            'no_message'       => 'required|string',
            'icon'             => 'required|string',
            'primary_color'    => 'required|string',
            'secondary_color'  => 'required|string',
            'recipient_name'   => 'nullable|string|max:255',
            'sender_name'      => 'nullable|string|max:255',
            'special_date'     => 'nullable|date',
            'personal_message' => 'nullable|string',
        ]);

        // Add celebration type and set as active
        $validated['celebration_type'] = $type;
        $validated['is_active']        = true;

        $celebration = Celebration::create($validated);

        // Handle photo uploads if any
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $index => $photo) {
                $path = $photo->store('celebration_photos', 'public');
                CelebrationPhoto::create([
                    'celebration_id' => $celebration->id,
                    'photo_path'     => $path,
                    'caption'        => $request->input("photo_captions.{$index}"),
                    'order' => $index + 1,
                ]);
            }
        }

        return redirect()->route('public.show', $celebration->slug)
            ->with('success', 'Your celebration has been created! Share this link: ' . route('public.show', $celebration->slug));
    }

    /**
     * Show the public celebration page (by slug)
     */
    public function publicShowBySlug(Celebration $celebration)
    {

        // Check if celebration is active
        if (! $celebration->is_active) {
            abort(404, 'Celebration not found');
        }

        $celebration->load('photos');

        // Check if password is required and unlocked
        $isUnlocked = session("celebration_unlocked_{$celebration->id}") === true;
        $isEditing  = false;
        

        return view('public.celebration_view', compact('celebration', 'isUnlocked', 'isEditing'));
  
    }

    /**
     * Show public edit form for a celebration
     */
    public function publicEdit($slug)
    {
        $celebration = Celebration::where('slug', $slug)->firstOrFail();

        // Only allow editing active celebrations
        if (! $celebration->is_active) {
            abort(404);
        }

        $celebration->load('photos', 'messages');

        // Check if password is required and unlocked (in edit mode, always unlocked)
        $isUnlocked = true;
        $isEditing  = true;

        return view('public.celebration', compact('celebration', 'isUnlocked', 'isEditing'));
    }

    /**
     * Update a celebration from public form
     */
    public function publicUpdate(Request $request, $slug)
    {
        $celebration = Celebration::where('slug', $slug)->firstOrFail();

        $validated = $request->validate([
            'title'                 => 'required|string|max:255',
            'lock_message'          => 'required|string|max:255',

            'subtitle'              => 'nullable|string|max:255',
            'love_message'          => 'required|string',
            'yes_message'           => 'required|string',
            'no_message'            => 'required|string',
            'icon'                  => 'required|string',
            'primary_color'         => 'required|string',
            'secondary_color'       => 'required|string',
            'recipient_name'        => 'nullable|string|max:255',
            'sender_name'           => 'nullable|string|max:255',
            'special_date'          => 'nullable|date',
            'personal_message'      => 'nullable|string',
            // Dynamic celebration fields
            'love_zone_title'       => 'nullable|string|max:255',
            'love_zone_message'     => 'nullable|string',
            'love_zone_quote'       => 'nullable|string',
            'music_title'           => 'nullable|string|max:255',
            'music_list'            => 'nullable|string',
            'gallery_title'         => 'nullable|string|max:255',
            'main_message'          => 'nullable|string',
            'button_text'           => 'nullable|string|max:255',
            'love_statement'        => 'nullable|string|max:255',
            'closing_message'       => 'nullable|string|max:255',
            'footer_message'        => 'nullable|string|max:255',
            'is_password_protected' => 'nullable|boolean',
            'password'              => 'nullable|string|max:255',
            'gallery_images'        => 'nullable|array',
            'gallery_images.*'      => 'image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $celebration->update($validated);

        // Handle new photo uploads
        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $photo) {
                $path = $photo->store('celebration_photos', 'public');
                CelebrationPhoto::create([
                    'celebration_id' => $celebration->id,
                    'photo_path'     => $path,
                    'caption'        => $request->input('photo_caption') ?? 'Celebration moment',
                ]);
            }
        }

        return redirect()->route('public.show', $celebration->slug)
            ->with('success', 'Your celebration has been updated!');
    }

    /**
     * Delete a photo from public interface
     */
    public function publicDeletePhoto($slug, CelebrationPhoto $photo)
    {
        $celebration = Celebration::where('slug', $slug)->firstOrFail();

        // Ensure photo belongs to this celebration
        if ($photo->celebration_id !== $celebration->id) {
            abort(404);
        }

        if ($photo->photo_path && Storage::disk('public')->exists($photo->photo_path)) {
            Storage::disk('public')->delete($photo->photo_path);
        }

        $photo->delete();

        return back()->with('success', 'Photo removed successfully!');
    }

    /**
     * Delete a celebration from public interface
     */
    public function publicDestroy($slug)
    {
        $celebration = Celebration::where('slug', $slug)->firstOrFail();

        // Delete all associated photos
        foreach ($celebration->photos as $photo) {
            if ($photo->photo_path && Storage::disk('public')->exists($photo->photo_path)) {
                Storage::disk('public')->delete($photo->photo_path);
            }
        }

        $celebration->photos()->delete();
        $celebration->messages()->delete();
        $celebration->delete();

        return redirect('/')->with('success', 'Your celebration has been deleted.');
    }

    /**
     * Duplicate a celebration
     */
    public function publicDuplicate($slug)
    {
        $original = Celebration::where('slug', $slug)->firstOrFail();

        $celebration = Celebration::create([
            'title'            => $original->title . ' (Copy)',
            'celebration_type' => $original->celebration_type,
            'love_message'     => $original->love_message,
            'yes_message'      => $original->yes_message,
            'no_message'       => $original->no_message,
            'icon'             => $original->icon,
            'primary_color'    => $original->primary_color,
            'secondary_color'  => $original->secondary_color,
            'recipient_name'   => $original->recipient_name,
            'sender_name'      => $original->sender_name,
            'special_date'     => $original->special_date,
            'personal_message' => $original->personal_message,
            'is_active'        => true,
        ]);

        // Duplicate photos
        foreach ($original->photos as $photo) {
            CelebrationPhoto::create([
                'celebration_id' => $celebration->id,
                'photo_path'     => $photo->photo_path,
                'photo_url'      => $photo->photo_url,
                'caption'        => $photo->caption,
                'order'          => $photo->order,
            ]);
        }

        return redirect()->route('public.edit', $celebration->slug)
            ->with('success', 'Celebration duplicated! You can now customize it.');
    }

    /**
     * Get dynamic content for the celebration type
     */
    private function getDynamicContent(Celebration $celebration)
    {
        // Base content structure with defaults
        $baseContent = [
            'title'            => $celebration->title,
            'lock_message'     => 'Hey pretty, whats the magic word? ❤️',
            'subhead'          => 'A special celebration',
            'question'         => 'Will you celebrate with me?',
            'love_status'      => 'You Make Me Happy!',
            'love_status_sub'  => 'This is wonderful!',
            'gallery_title'    => 'Photo Gallery',
            'reasons_title'    => 'Why You Matter',
            'reasons'          => [
                'Your smile lights up any room.',
                'Your kindness touches everyone.',
                'You make ordinary days special.',
                'Your laughter is contagious.',
                'You inspire me daily.',
            ],
            'final_message'    => 'Thank you for celebrating with me!',
            'footer_text'      => 'Created with love',
            'developer_credit' => 'Celebration Page',
            'no_messages'      => [
                'Please reconsider!',
                'Are you sure?',
                'Let\'s make it special!',
                'You deserve this!',
                'Please say yes!',
            ],
        ];

        // Type-specific content (only for elements that aren't user-editable)
        $typeSpecificContent = [
            'birthday'    => [
                'subhead'          => 'To my amazing friend/family member',
                'lock_message'     => 'Hey pretty, whats the magic word? ❤️',

                'question'         => 'Will you celebrate your special day with me?',
                'love_status'      => 'LET\'S CELEBRATE!',
                'love_status_sub'  => 'This is going to be amazing!',
                'carousel_text'    => 'You make every day special',
                'special_quote'    => 'Birthdays are nature\'s way of telling us to eat more cake.',
                'quote_author'     => 'Unknown',
                'couple_caption'   => 'Here\'s to another year of amazing memories',
                'gallery_title'    => 'Your beautiful journey',
                'reasons_title'    => 'Why You\'re Amazing',
                'reasons'          => [
                    'Your smile lights up any room.',
                    'Your kindness touches everyone.',
                    'You make ordinary days special.',
                    'Your laughter is contagious.',
                    'You inspire me daily.',
                    'You\'re always there for others.',
                    'Your creativity amazes me.',
                    'You make the world better.',
                    'Your friendship means everything.',
                    'You deserve all the happiness.',
                ],
                'final_message'    => 'Here\'s to another amazing year',
                'footer_text'      => 'Happy Birthday with all my love',
                'developer_credit' => 'Made with love for your special day',
            ],
            'anniversary' => [
                'subhead'          => 'Celebrating our beautiful journey together',
                'lock_message'     => 'Hey pretty, whats the magic word? ❤️',

                'question'         => 'Will you celebrate our special milestone with me?',
                'love_status'      => 'OUR LOVE STORY CONTINUES!',
                'love_status_sub'  => 'Another chapter of forever!',
                'carousel_text'    => 'Our love grows stronger every day',
                'special_quote'    => 'A successful marriage requires falling in love many times, always with the same person.',
                'quote_author'     => 'Mignon McLaughlin',
                'couple_caption'   => 'Every moment with you is a treasure',
                'gallery_title'    => 'Our beautiful journey together',
                'reasons_title'    => 'Why Our Love Works',
                'reasons'          => [
                    'You understand me completely.',
                    'We laugh at the same things.',
                    'You support my dreams.',
                    'We grow together.',
                    'Your love is unconditional.',
                    'We communicate openly.',
                    'You make me a better person.',
                    'Our partnership is strong.',
                    'We respect each other.',
                    'Our love is forever.',
                ],
                'final_message'    => 'Here\'s to many more years together',
                'footer_text'      => 'Anniversary wishes with all my love',
                'developer_credit' => 'Celebrating your beautiful love story',
            ],
            'valentine'   => [
                'subhead'          => 'To my dearest, my soulmate',
                'lock_message'     => 'Hey pretty, whats the magic word? ❤️',

                'question'         => 'My love, will you be my Valentine?',
                'love_status'      => 'YOU SAID YES!',
                'love_status_sub'  => 'My heart exploded with happiness!',
                'carousel_text'    => 'You are my today and all of my tomorrows',
                'special_quote'    => 'I love you not only for what you are, but for what I am when I am with you.',
                'quote_author'     => 'Sanga Carter',
                'couple_caption'   => 'Every love story is beautiful, but yours is my favorite',
                'gallery_title'    => 'My endless inspiration',
                'reasons_title'    => '10 Reasons Why I Love You',
                'reasons'          => [
                    'Your smile lights up my world.',
                    'Your kindness inspires me daily.',
                    'You understand me without words.',
                    'You make ordinary moments magical.',
                    'Your laughter is my favorite sound.',
                    'You believe in me when I doubt myself.',
                    'You\'re the first thought in my morning.',
                    'You\'re my best friend and soulmate.',
                    'You love me even with my flaws.',
                    'You are my forever Valentine.',
                ],
                'final_message'    => 'Forever yours, always and always',
                'footer_text'      => 'With all my love, today and every day',
                'developer_credit' => 'Design and Developed By: Sanga ❤️ Roisha',
            ],
            'wedding'     => [
                'subhead'          => 'Celebrating our forever together',
                'lock_message'     => 'Hey pretty, whats the magic word? ❤️',

                'question'         => 'Will you celebrate our wedding day with me?',
                'love_status'      => 'FOREVER STARTS TODAY!',
                'love_status_sub'  => 'Our wedding journey begins!',
                'carousel_text'    => 'Together forever, starting today',
                'special_quote'    => 'A successful marriage requires falling in love many times, always with the same person.',
                'quote_author'     => 'Mignon McLaughlin',
                'couple_caption'   => 'Our wedding day memories',
                'gallery_title'    => 'Our wedding celebration',
                'reasons_title'    => 'Why You\'re My Perfect Partner',
                'reasons'          => [
                    'You complete me in every way.',
                    'Together we\'re stronger.',
                    'Your love inspires me daily.',
                    'We share the same dreams.',
                    'You make me a better person.',
                    'Our love is eternal.',
                    'You\'re my best friend.',
                    'We respect and cherish each other.',
                    'Our partnership is blessed.',
                    'Forever and always.',
                ],
                'final_message'    => 'Here\'s to our happily ever after',
                'footer_text'      => 'Wedding wishes with eternal love',
                'developer_credit' => 'Celebrating your wedding day',
            ],
            'engagement'  => [
                'subhead'          => 'Celebrating our engagement',
                'lock_message'     => 'Hey pretty, whats the magic word? ❤️',

                'question'         => 'Will you celebrate our engagement with me?',
                'love_status'      => 'ENGAGED AND ECSTATIC!',
                'love_status_sub'  => 'Our forever begins now!',
                'carousel_text'    => 'Engaged to my soulmate',
                'special_quote'    => 'The best thing to hold onto in life is each other.',
                'quote_author'     => 'Audrey Hepburn',
                'couple_caption'   => 'Our engagement memories',
                'gallery_title'    => 'Our engagement celebration',
                'reasons_title'    => 'Why I Chose You',
                'reasons'          => [
                    'You\'re my perfect match.',
                    'Your love completes me.',
                    'We share the same values.',
                    'You make me incredibly happy.',
                    'Together we\'re unstoppable.',
                    'You\'re my best friend.',
                    'Our future is bright.',
                    'You understand me completely.',
                    'We respect each other deeply.',
                    'Forever starts with you.',
                ],
                'final_message'    => 'Here\'s to our engagement and future together',
                'footer_text'      => 'Engagement wishes with all my love',
                'developer_credit' => 'Celebrating your engagement',
            ],
            'graduation'  => [
                'subhead'          => 'Celebrating your achievement',
                'lock_message'     => 'Hey pretty, whats the magic word? ❤️',

                'question'         => 'Will you celebrate your graduation with me?',
                'love_status'      => 'CONGRATULATIONS GRADUATE!',
                'love_status_sub'  => 'Your hard work paid off!',
                'carousel_text'    => 'Proud of your accomplishment',
                'special_quote'    => 'The beautiful thing about learning is that no one can take it away from you.',
                'quote_author'     => 'B.B. King',
                'couple_caption'   => 'Your graduation memories',
                'gallery_title'    => 'Your graduation celebration',
                'reasons_title'    => 'Why I\'m Proud of You',
                'reasons'          => [
                    'Your dedication is inspiring.',
                    'You worked incredibly hard.',
                    'Your achievement deserves celebration.',
                    'You\'re incredibly intelligent.',
                    'Your perseverance paid off.',
                    'You set a great example.',
                    'Your future is bright.',
                    'You deserve all the success.',
                    'Your hard work was worth it.',
                    'Congratulations on your achievement!',
                ],
                'final_message'    => 'Here\'s to your bright future',
                'footer_text'      => 'Graduation wishes with pride',
                'developer_credit' => 'Celebrating your graduation',
            ],
            'promotion'   => [
                'subhead'          => 'Celebrating your success',
                'lock_message'     => 'Hey pretty, whats the magic word? ❤️',

                'question'         => 'Will you celebrate your promotion with me?',
                'love_status'      => 'CONGRATULATIONS ON YOUR PROMOTION!',
                'love_status_sub'  => 'Your hard work paid off!',
                'carousel_text'    => 'Proud of your professional success',
                'special_quote'    => 'The only way to do great work is to love what you do.',
                'quote_author'     => 'Steve Jobs',
                'couple_caption'   => 'Your career milestone',
                'gallery_title'    => 'Your promotion celebration',
                'reasons_title'    => 'Why You Deserve This Success',
                'reasons'          => [
                    'Your dedication is remarkable.',
                    'You worked incredibly hard.',
                    'Your talent is undeniable.',
                    'You deserve this recognition.',
                    'Your skills are exceptional.',
                    'You set high standards.',
                    'Your future is promising.',
                    'You inspire others.',
                    'Your success is well-earned.',
                    'Congratulations on your achievement!',
                ],
                'final_message'    => 'Here\'s to your continued success',
                'footer_text'      => 'Promotion wishes with pride',
                'developer_credit' => 'Celebrating your professional success',
            ],
            'baby_shower' => [
                'subhead'          => 'Celebrating the upcoming arrival',
                'lock_message'     => 'Hey pretty, whats the magic word? ❤️',

                'question'         => 'Will you celebrate this baby shower with me?',
                'love_status'      => 'BABY ON THE WAY!',
                'love_status_sub'  => 'Exciting times ahead!',
                'carousel_text'    => 'Celebrating new life and joy',
                'special_quote'    => 'A baby is something you carry inside you for nine months, in your arms for three years, and in your heart till the day you die.',
                'quote_author'     => 'Mary Mason',
                'couple_caption'   => 'Baby shower memories',
                'gallery_title'    => 'Baby shower celebration',
                'reasons_title'    => 'Why This Baby is Lucky',
                'reasons'          => [
                    'Amazing parents await.',
                    'Love surrounds this baby.',
                    'Bright future ahead.',
                    'Family ready to welcome.',
                    'Joy fills the air.',
                    'New life brings happiness.',
                    'Blessings abound.',
                    'Wonderful journey begins.',
                    'Love grows already.',
                    'Celebration of life!',
                ],
                'final_message'    => 'Here\'s to the upcoming arrival',
                'footer_text'      => 'Baby shower wishes with joy',
                'developer_credit' => 'Celebrating new life',
            ],
            'retirement'  => [
                'subhead'          => 'Celebrating your retirement',

                'lock_message'     => 'Hey pretty, whats the magic word? ❤️',

                'question'         => 'Will you celebrate your retirement with me?',
                'love_status'      => 'CONGRATULATIONS ON RETIREMENT!',
                'love_status_sub'  => 'Time for new adventures!',
                'carousel_text'    => 'Celebrating your well-deserved rest',
                'special_quote'    => 'Retirement is the beginning of the best part of your life.',
                'quote_author'     => 'Unknown',
                'couple_caption'   => 'Your retirement memories',
                'gallery_title'    => 'Retirement celebration',
                'reasons_title'    => 'Why You Deserve This Retirement',
                'reasons'          => [
                    'Your hard work is done.',
                    'You earned this rest.',
                    'New adventures await.',
                    'Your dedication was exemplary.',
                    'You set a great example.',
                    'Your wisdom is valued.',
                    'Time for personal pursuits.',
                    'You deserve relaxation.',
                    'Your legacy continues.',
                    'Congratulations on retirement!',
                ],
                'final_message'    => 'Here\'s to your retirement adventures',
                'footer_text'      => 'Retirement wishes with appreciation',
                'developer_credit' => 'Celebrating your retirement',
            ],
            'mother_day'  => [
                'subhead'          => 'Celebrating the amazing mother you are',
                'lock_message'     => 'Hey pretty, whats the magic word? ❤️',

                'question'         => 'Will you celebrate Mother\'s Day with me?',
                'love_status'      => 'HAPPY MOTHER\'S DAY!',
                'love_status_sub'  => 'You\'re the best mom ever!',
                'carousel_text'    => 'Celebrating your motherhood',
                'special_quote'    => 'A mother\'s love is the fuel that enables a normal human being to do the impossible.',
                'quote_author'     => 'Marion C. Garretty',
                'couple_caption'   => 'Mother\'s Day memories',
                'gallery_title'    => 'Celebrating motherhood',
                'reasons_title'    => 'Why You\'re an Amazing Mother',
                'reasons'          => [
                    'Your love is unconditional.',
                    'You sacrifice everything.',
                    'Your strength inspires us.',
                    'You teach us daily.',
                    'Your wisdom guides us.',
                    'You\'re always there.',
                    'Your care is endless.',
                    'You make us better.',
                    'Your love is our foundation.',
                    'You\'re our hero.',
                ],
                'final_message'    => 'Happy Mother\'s Day to the best mom',
                'footer_text'      => 'Mother\'s Day wishes with love',
                'developer_credit' => 'Celebrating amazing mothers',
            ],
            'father_day'  => [
                'subhead'          => 'Celebrating the amazing father you are',
                'lock_message'     => 'Hey pretty, whats the magic word? ❤️',

                'question'         => 'Will you celebrate Father\'s Day with me?',
                'love_status'      => 'HAPPY FATHER\'S DAY!',
                'love_status_sub'  => 'You\'re the best dad ever!',
                'carousel_text'    => 'Celebrating your fatherhood',
                'special_quote'    => 'A father\'s smile has been known to light up a child\'s entire day.',
                'quote_author'     => 'Susan Gale',
                'couple_caption'   => 'Father\'s Day memories',
                'gallery_title'    => 'Celebrating fatherhood',
                'reasons_title'    => 'Why You\'re an Amazing Father',
                'reasons'          => [
                    'Your strength inspires us.',
                    'You teach us important lessons.',
                    'Your guidance is invaluable.',
                    'You provide for our needs.',
                    'Your love is our foundation.',
                    'You\'re always there for us.',
                    'Your wisdom guides us.',
                    'You make us proud.',
                    'Your care is endless.',
                    'You\'re our hero.',
                ],
                'final_message'    => 'Happy Father\'s Day to the best dad',
                'footer_text'      => 'Father\'s Day wishes with love',
                'developer_credit' => 'Celebrating amazing fathers',
            ],
            'christmas'   => [
                'subhead'          => 'Celebrating the holiday season',
                'lock_message'     => 'Hey pretty, whats the magic word? ❤️',

                'question'         => 'Will you celebrate Christmas with me?',
                'love_status'      => 'MERRY CHRISTMAS!',
                'love_status_sub'  => 'Season\'s greetings and joy!',
                'carousel_text'    => 'Celebrating the magic of Christmas',
                'special_quote'    => 'Christmas is not as much about opening our presents as opening our hearts.',
                'quote_author'     => 'Janice Maeditere',
                'couple_caption'   => 'Christmas memories and joy',
                'gallery_title'    => 'Christmas celebrations',
                'reasons_title'    => 'Why Christmas is Special',
                'reasons'          => [
                    'Family and friends gather.',
                    'Love fills the air.',
                    'Traditions bring joy.',
                    'Giving brings happiness.',
                    'Lights brighten the season.',
                    'Music fills our hearts.',
                    'Memories are made.',
                    'Hope renews our spirits.',
                    'Peace surrounds us.',
                    'Joy is everywhere.',
                ],
                'final_message'    => 'Merry Christmas and happy holidays',
                'footer_text'      => 'Christmas wishes with joy',
                'developer_credit' => 'Celebrating the holiday season',
            ],
            'new_year'    => [
                'subhead'          => 'Celebrating the new year',
                'lock_message'     => 'Hey pretty, whats the magic word? ❤️',

                'question'         => 'Will you celebrate the new year with me?',
                'love_status'      => 'HAPPY NEW YEAR!',
                'love_status_sub'  => 'Here\'s to new beginnings!',
                'carousel_text'    => 'Celebrating new opportunities',
                'special_quote'    => 'The new year stands before us, like a chapter in a book, waiting to be written.',
                'quote_author'     => 'Melody Beattie',
                'couple_caption'   => 'New Year celebrations',
                'gallery_title'    => 'New Year memories',
                'reasons_title'    => 'Why the New Year is Special',
                'reasons'          => [
                    'Fresh start awaits.',
                    'New opportunities abound.',
                    'Goals to achieve.',
                    'Memories to make.',
                    'Growth and change.',
                    'Hope for tomorrow.',
                    'Dreams to pursue.',
                    'Love to share.',
                    'Joy to experience.',
                    'Future to embrace.',
                ],
                'final_message'    => 'Happy New Year and bright future',
                'footer_text'      => 'New Year wishes with hope',
                'developer_credit' => 'Celebrating new beginnings',
            ],
            'other'       => [
                'subhead'          => 'Celebrating this special occasion',
                'lock_message'     => 'Hey pretty, whats the magic word? ❤️',

                'question'         => 'Will you celebrate with me?',
                'love_status'      => 'LET\'S CELEBRATE!',
                'love_status_sub'  => 'This is going to be amazing!',
                'carousel_text'    => 'Celebrating this special moment',
                'special_quote'    => 'Celebrate what you want to see more of.',
                'quote_author'     => 'Tom Peters',
                'couple_caption'   => 'Special celebration memories',
                'gallery_title'    => 'Celebration memories',
                'reasons_title'    => 'Why This Moment Matters',
                'reasons'          => [
                    'Life is worth celebrating.',
                    'Special moments deserve recognition.',
                    'Joy should be shared.',
                    'Memories should be made.',
                    'Love should be expressed.',
                    'Achievements deserve praise.',
                    'Friendships should be honored.',
                    'Life\'s beauty should be acknowledged.',
                    'Happiness should be celebrated.',
                    'Every moment is precious.',
                ],
                'final_message'    => 'Here\'s to celebrating life',
                'footer_text'      => 'Celebration wishes with joy',
                'developer_credit' => 'Celebrating life\'s special moments',
            ],
        ];

        // Merge base content with type-specific content
        $typeContent = $typeSpecificContent[$celebration->celebration_type] ?? $typeSpecificContent['other'];

        // Override with user-inputted data where available
        if (! empty($celebration->recipient_name)) {
            $typeContent['subhead'] = "To my dear {$celebration->recipient_name}";
        }

        if (! empty($celebration->sender_name)) {
            $typeContent['footer_text'] = "With love from {$celebration->sender_name}";
        }

        if (! empty($celebration->personal_message)) {
            $typeContent['carousel_text'] = $celebration->personal_message;
        }

        // Always use the celebration's actual messages
        $typeContent['question'] = $celebration->love_message ?: $typeContent['question'];

        return array_merge($baseContent, $typeContent);
    }

    /**
     * Show dynamic celebration page by slug
     */
    public function showDynamic($slug)
    {
        $celebration = Celebration::where('slug', $slug)->firstOrFail();

        // Check if celebration is active
        if (! $celebration->is_active) {
            abort(404, 'Celebration not found');
        }

        $celebration->load('photos');

        // Check if password is required and unlocked
        $isUnlocked = session("celebration_unlocked_{$celebration->id}") === true;
        $isEditing  = false;
        

        return view('public.celebration_dynamic', compact('celebration', 'isUnlocked', 'isEditing'));
    }

    /**
     * Show dynamic celebration edit form
     */
    public function editDynamic($slug)
    {
        $celebration = Celebration::where('slug', $slug)->firstOrFail();

        // Ensure user owns this celebration or is admin
        // TODO: Add authorization check here

        $celebration->load('photos');

        $isUnlocked = true; // In edit mode, always unlocked
        $isEditing  = true;

        return view('public.celebration_dynamic', compact('celebration', 'isUnlocked', 'isEditing'));
    }

    /**
     * Update dynamic celebration
     */
    public function updateDynamic(Request $request, $slug)
    {
        $celebration = Celebration::where('slug', $slug)->firstOrFail();

        $validated = $request->validate([
            'title'                 => 'required|string|max:255',
            'subtitle'              => 'nullable|string|max:255',
            'love_zone_message'     => 'nullable|string',
            'love_zone_title'       => 'nullable|string|max:255',
            'love_zone_quote'       => 'nullable|string',
            'music_title'           => 'nullable|string|max:255',
            'music_list'            => 'nullable|string',
            'gallery_title'         => 'nullable|string|max:255',
            'gallery_images'        => 'nullable|array',
            'gallery_images.*'      => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'main_message'          => 'nullable|string',
            'button_text'           => 'nullable|string|max:255',
            'love_statement'        => 'nullable|string|max:255',
            'closing_message'       => 'nullable|string|max:255',
            'footer_message'        => 'nullable|string|max:255',
            'is_password_protected' => 'nullable|boolean',
            'password'              => 'nullable|string|max:255',
            'lock_message'          => 'nullable|string|max:255',
        ]);

        // Update celebration fields
        $celebration->update($validated);

        // Handle new photo uploads
        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $photo) {
                $path = $photo->store('celebration_photos', 'public');
                CelebrationPhoto::create([
                    'celebration_id' => $celebration->id,
                    'photo_path'     => $path,
                    'caption'        => $request->input('photo_caption') ?? 'Celebration moment',
                ]);
            }
        }

        return redirect()->route('celebrations.show.dynamic', $celebration->slug)
            ->with('success', 'Celebration updated successfully!');
    }

    /**
     * Unlock celebration with password
     */
    public function unlockCelebration(Request $request, $slug)
    {
        $celebration = Celebration::where('slug', $slug)->firstOrFail();

        $request->validate([
            'password' => 'required|string',
        ]);

        if ($request->password === $celebration->password) {
            session(["celebration_unlocked_{$celebration->id}" => true]);
            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false, 'message' => 'Incorrect password'], 401);
    }
}
