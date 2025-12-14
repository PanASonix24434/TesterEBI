<?php
<<<<<<< HEAD

=======
>>>>>>> testerebi/pali_MS04&MS05_2
namespace App\Events;

use App\Models\Appeal;
use Illuminate\Broadcasting\Channel;
<<<<<<< HEAD
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class AppealUpdated
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $appeal;

    /**
     * Create a new event instance.
     */
=======
use Illuminate\Queue\SerializesModels;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;

class AppealUpdated implements ShouldBroadcast
{
    use InteractsWithSockets, SerializesModels;

    public $appeal;

>>>>>>> testerebi/pali_MS04&MS05_2
    public function __construct(Appeal $appeal)
    {
        $this->appeal = $appeal;
    }

<<<<<<< HEAD
    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('appeal.' . $this->appeal->id),
        ];
    }
}
=======
    public function broadcastOn()
    {
        return new Channel('amendments');
    }
}
>>>>>>> testerebi/pali_MS04&MS05_2
