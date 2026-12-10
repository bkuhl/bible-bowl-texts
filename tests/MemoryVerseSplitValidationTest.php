<?php

declare(strict_types=1);

namespace BKuhl\BibleBowlTexts\Tests;

use BKuhl\BibleCSB\BookFactory;
use BKuhl\BibleBowlTexts\BibleBowlWordCounter;
use BKuhl\BibleBowlTexts\MemoryVerseTextResolver;
use BKuhl\BibleBowlTexts\SeasonFactory;
use PHPUnit\Framework\TestCase;

class MemoryVerseSplitValidationTest extends TestCase
{
    private BibleBowlWordCounter $counter;

    private MemoryVerseTextResolver $textResolver;

    protected function setUp(): void
    {
        $this->counter = new BibleBowlWordCounter();
        $this->textResolver = new MemoryVerseTextResolver(new BookFactory());
    }

    public function testActs1Verses4And5TeenSplitAfterWord28(): void
    {
        $factory = new SeasonFactory(__DIR__ . '/../data');
        $season = $factory->getSeasonById('18');
        $this->assertNotNull($season);

        $meta = $season->getMemoryVerses()['books']['44']['chapters']['1']['verses']['4-5'];
        $text = $this->textResolver->getCombinedText(44, 1, '4-5');
        $split = $this->counter->splitAt($text, $meta['split_after_word']);

        $this->assertSame(28, $meta['split_after_word']);
        $this->assertStringEndsWith('about;', $split['lead_in']);
        $this->assertStringStartsWith('for John baptized', $split['answer']);
    }

    /**
     * Answer text (line 2) from the official beginner study guide, blocks 1–2.
     *
     * @return array<string, array{0: string, 1: int, 2: string}>
     */
    public static function beginnerStudyGuideSplitProvider(): array
    {
        return [
            '6:10' => ['6:10', 10, 'and the Spirit by whom he was speaking.'],
            '7:55' => ['7:55', 9, 'He saw the glory of God, and Jesus standing at the right hand of God.'],
            '7:59' => ['7:59', 5, 'he called out, "Lord Jesus, receive my spirit!"'],
            '7:60' => ['7:60', 18, 'And after saying this, he fell asleep.'],
            '8:4-5' => ['8:4-5', 12, 'Philip went down to a city in Samaria and proclaimed the Messiah to them.'],
            '8:35' => ['8:35', 10, 'beginning with that Scripture.'],
            '8:36' => ['8:36', 12, 'The eunuch said, "Look, there\'s water. What would keep me from being baptized?"'],
            '9:4-5' => ['9:4-5', 18, '"Who are you, Lord? " Saul said. "I am Jesus, the one you are persecuting," he replied.'],
            '9:15' => ['9:15', 14, 'to take my name to Gentiles, kings, and Israelites.'],
            '9:20' => ['9:20', 8, '"He is the Son of God."'],
            '9:22' => ['9:22', 13, 'by proving that Jesus is the Messiah.'],
            '9:31' => ['9:31', 14, 'Living in the fear of the Lord and encouraged by the Holy Spirit, it increased in numbers.'],
            '10:4' => ['10:4', 15, '"Your prayers and your acts of charity have ascended as a memorial offering before God.'],
            '10:34-35' => ['10:34-35', 13, 'but in every nation the person who fears him and does what is right is acceptable to him.'],
            '10:36' => ['10:36', 7, 'proclaiming the good news of peace through Jesus Christ — he is Lord of all.'],
            '10:39' => ['10:39', 16, 'and yet they killed him by hanging him on a tree.'],
            '10:42' => ['10:42', 11, 'that he is the one appointed by God to be the judge of the living and the dead.'],
            '10:43' => ['10:43', 10, 'everyone who believes in him receives forgiveness of sins."'],
            '10:45' => ['10:45', 10, 'because the gift of the Holy Spirit had been poured out even on the Gentiles.'],
            '10:47' => ['10:47', 11, 'who have received the Holy Spirit just as we have?"'],
            '11:21' => ['11:21', 6, 'and a large number who believed turned to the Lord.'],
            '11:23' => ['11:23', 12, 'and encouraged all of them to remain true to the Lord with devoted hearts,'],
            '12:5' => ['12:5', 6, 'but the church was praying fervently to God for him.'],
            '12:11' => ['12:11', 19, 'and rescued me from Herod\'s grasp and from all that the Jewish people expected."'],
        ];
    }

    /**
     * Teen season 18 single-verse references that share the beginner study guide split.
     *
     * @return array<string, array{0: string, 1: int, 2: string}>
     */
    public static function teenSharedStudyGuideSplitProvider(): array
    {
        $shared = ['8:36', '9:31', '10:4', '10:39', '10:45', '10:47', '11:23'];

        return array_intersect_key(self::beginnerStudyGuideSplitProvider(), array_flip($shared));
    }

    /**
     * @dataProvider beginnerStudyGuideSplitProvider
     */
    public function testBeginnerSeason18SplitsMatchStudyGuide(string $ref, int $expectedSplit, string $expectedAnswer): void
    {
        $this->assertActsSplitMatchesStudyGuide('18', SeasonFactory::PROGRAM_BEGINNER, $ref, $expectedSplit, $expectedAnswer);
    }

    /**
     * @dataProvider teenSharedStudyGuideSplitProvider
     */
    public function testTeenSeason18SharedSingleVerseSplitsMatchStudyGuide(string $ref, int $expectedSplit, string $expectedAnswer): void
    {
        $this->assertActsSplitMatchesStudyGuide('18', null, $ref, $expectedSplit, $expectedAnswer);
    }

    /**
     * Answer text (line 2) from the official season 19 beginner study guide, blocks 1–2.
     *
     * @return array<string, array{0: string, 1: int, 2: string}>
     */
    public static function beginnerSeason19StudyGuideSplitProvider(): array
    {
        return [
            '16:25' => ['16:25', 12, 'and the prisoners were listening to them.'],
            '16:30-31' => ['16:30-31', 14, 'They said, "Believe in the Lord Jesus, and you will be saved — you and your household."'],
            '17:11' => ['17:11', 12, 'since they received the word with eagerness and examined the Scriptures daily to see if these things were so.'],
            '17:24' => ['17:24', 10, 'he is Lord of heaven and earth — does not live in shrines made by hands.'],
            '17:25' => ['17:25', 12, 'since he himself gives everyone life and breath and all things.'],
            '17:26' => ['17:26', 14, 'and has determined their appointed times and the boundaries of where they live.'],
            '17:27' => ['17:27', 18, 'though he is not far from each one of us.'],
            '17:28' => ['17:28', 11, 'as even some of your own poets have said, \'For we are also his offspring.\''],
            '17:29' => ['17:29', 20, 'an image fashioned by human art and imagination.'],
            '17:30' => ['17:30', 7, 'God now commands all people everywhere to repent,'],
            '18:9' => ['18:9', 12, 'but keep on speaking and don\'t be silent.'],
            '18:10' => ['18:10', 17, 'because I have many people in this city."'],
            '21:18-19' => ['21:18-19', 16, 'After greeting them, he reported in detail what God had done among the Gentiles through his ministry.'],
            '22:6' => ['22:6', 7, 'about noon an intense light from heaven suddenly flashed around me.'],
            '22:7' => ['22:7', 12, '\'Saul, Saul, why are you persecuting me?\''],
            '22:8' => ['22:8', 6, '"He said to me, \'I am Jesus of Nazareth, the one you are persecuting.\''],
            '22:9' => ['22:9', 9, 'but they did not hear the voice of the one who was speaking to me.'],
            '22:12-13' => ['22:12-13', 21, 'came and stood by me and said, \'Brother Saul, regain your sight.\' And in that very hour I looked up and saw him.'],
            '22:14' => ['22:14', 15, 'to see the Righteous One, and to hear the words from his mouth,'],
            '22:16' => ['22:16', 11, 'and wash away your sins, calling on his name.\''],
            '22:21' => ['22:21', 10, 'far away to the Gentiles.\'"'],
            '23:1' => ['23:1', 8, '"Brothers, I have lived my life before God in all good conscience to this day."'],
            '23:11' => ['23:11', 12, 'For as you have testified about me in Jerusalem, so it is necessary for you to testify in Rome."'],
            '28:2' => ['28:2', 7, 'They lit a fire and took us all in, since it was raining and cold.'],
        ];
    }

    /**
     * @dataProvider beginnerSeason19StudyGuideSplitProvider
     */
    public function testBeginnerSeason19SplitsMatchStudyGuide(string $ref, int $expectedSplit, string $expectedAnswer): void
    {
        $this->assertActsSplitMatchesStudyGuide('19', SeasonFactory::PROGRAM_BEGINNER, $ref, $expectedSplit, $expectedAnswer);
    }

    /**
     * Answer text (line 2) from the official season 19 teen study guide, blocks 1–3.
     *
     * @return array<string, array{0: string, 1: int, 2: string}>
     */
    public static function teenSeason19StudyGuideSplitProvider(): array
    {
        return [
            '13:22' => ['13:22', 14, '\'I have found David the son of Jesse to be a man after my own heart, who will carry out all my will.\''],
            '13:25' => ['13:25', 20, 'But one is coming after me, and I am not worthy to untie the sandals on his feet.\''],
            '13:30-31' => ['13:30-31', 13, 'to those who came up with him from Galilee to Jerusalem, who are now his witnesses to the people.'],
            '13:33' => ['13:33', 12, 'as it is written in the second Psalm: You are my Son; today I have become your Father.'],
            '13:34' => ['13:34', 13, 'he has spoken in this way, I will give you the holy and sure promises of David.'],
            '13:38' => ['13:38', 10, 'that through this man forgiveness of sins is being proclaimed to you.'],
            '13:39' => ['13:39', 7, 'from everything that you could not be justified from through the law of Moses.'],
            '13:46' => ['13:46', 18, 'Since you reject it and judge yourselves unworthy of eternal life, we are turning to the Gentiles.'],
            '13:47' => ['13:47', 18, 'to bring salvation to the ends of the earth."'],
            '14:15' => ['14:15', 22, 'that you turn from these worthless things to the living God, who made the heaven, the earth, the sea, and everything in them.'],
            '14:22' => ['14:22', 15, '"It is necessary to go through many hardships to enter the kingdom of God."'],
            '15:11' => ['15:11', 9, 'through the grace of the Lord Jesus in the same way they are."'],
            '15:20' => ['15:20', 14, 'from sexual immorality, from eating anything that has been strangled, and from blood.'],
            '16:25' => ['16:25', 12, 'and the prisoners were listening to them.'],
            '16:30-31' => ['16:30-31', 14, 'They said, "Believe in the Lord Jesus, and you will be saved— you and your household."'],
            '17:3' => ['17:3', 17, '"This Jesus I am proclaiming to you is the Messiah."'],
            '17:24' => ['17:24', 10, 'he is Lord of heaven and earth— does not live in shrines made by hands.'],
            '17:25' => ['17:25', 12, 'since he himself gives everyone life and breath and all things.'],
            '17:26' => ['17:26', 14, 'and has determined their appointed times and the boundaries of where they live.'],
            '17:27' => ['17:27', 18, 'though he is not far from each one of us.'],
            '17:29' => ['17:29', 20, 'an image fashioned by human art and imagination.'],
            '17:31' => ['17:31', 22, 'He has provided proof of this to everyone by raising him from the dead."'],
            '18:9-10' => ['18:9-10', 20, 'For I am with you, and no one will lay a hand on you to hurt you, because I have many people in this city."'],
            '19:4-5' => ['19:4-5', 28, 'When they heard this, they were baptized into the name of the Lord Jesus.'],
            '20:20-21' => ['20:20-21', 25, 'I testified to both Jews and Greeks about repentance toward God and faith in our Lord Jesus.'],
            '20:24' => ['20:24', 17, 'and the ministry I received from the Lord Jesus, to testify to the gospel of God\'s grace.'],
            '20:28' => ['20:28', 20, 'to shepherd the church of God, which he purchased with his own blood.'],
            '20:29-30' => ['20:29-30', 17, 'Men will rise up even from your own number and distort the truth to lure the disciples into following them.'],
            '20:32' => ['20:32', 14, 'which is able to build you up and to give you an inheritance among all who are sanctified.'],
            '20:35' => ['20:35', 18, 'and to remember the words of the Lord Jesus, because he said, \'It is more blessed to give than to receive.\'"'],
            '21:13' => ['21:13', 12, 'For I am ready not only to be bound but also to die in Jerusalem for the name of the Lord Jesus."'],
            '21:18-19' => ['21:18-19', 16, 'After greeting them, he reported in detail what God had done among the Gentiles through his ministry.'],
            '22:6-7' => ['22:6-7', 18, 'I fell to the ground and heard a voice saying to me, \'Saul, Saul, why are you persecuting me?\''],
            '22:8' => ['22:8', 6, '"He said to me, \'I am Jesus of Nazareth, the one you are persecuting.\''],
            '22:12-13' => ['22:12-13', 21, 'came and stood by me and said, \'Brother Saul, regain your sight.\' And in that very hour I looked up and saw him.'],
            '22:14-15' => ['22:14-15', 28, 'since you will be a witness for him to all people of what you have seen and heard.'],
            '22:16' => ['22:16', 11, 'and wash away your sins, calling on his name.\''],
            '23:1' => ['23:1', 8, '"Brothers, I have lived my life before God in all good conscience to this day."'],
            '23:6' => ['23:6', 16, 'he cried out in the Sanhedrin, "Brothers, I am a Pharisee, a son of Pharisees. I am being judged because of the hope of the resurrection of the dead!"'],
            '23:11' => ['23:11', 12, 'For as you have testified about me in Jerusalem, so it is necessary for you to testify in Rome."'],
            '28:23' => ['28:23', 26, 'He tried to persuade them about Jesus from both the Law of Moses and the Prophets.'],
            '28:26' => ['28:26', 17, 'and you will always be looking, but never perceiving.'],
            '28:27' => ['28:27', 21, 'otherwise they might see with their eyes and hear with their ears, understand with their heart and turn, and I would heal them.'],
            '28:28' => ['28:28', 12, 'has been sent to the Gentiles; they will listen."'],
            '28:30-31' => ['28:30-31', 17, 'proclaiming the kingdom of God and teaching about the Lord Jesus Christ with all boldness and without hindrance.'],
        ];
    }

    /**
     * @dataProvider teenSeason19StudyGuideSplitProvider
     */
    public function testTeenSeason19SplitsMatchStudyGuide(string $ref, int $expectedSplit, string $expectedAnswer): void
    {
        $this->assertActsSplitMatchesStudyGuide('19', null, $ref, $expectedSplit, $expectedAnswer);
    }

    /**
     * @dataProvider seasonProgramProvider
     */
    public function testMemoryVerseSplitPositionsAreValid(string $seasonId, ?string $program): void
    {
        $factory = new SeasonFactory(__DIR__ . '/../data');
        $season = $factory->getSeasonById($seasonId, $program);
        $this->assertNotNull($season);

        $invalid = $this->collectInvalidSplitPositions($season->getMemoryVerses());

        $this->assertSame([], $invalid, 'Invalid split_after_word values found: ' . implode('; ', $invalid));
    }

    /**
     * @return list<array{0: string, 1: ?string}>
     */
    public static function seasonProgramProvider(): array
    {
        $cases = [];

        foreach (['16', '17', '18', '19'] as $seasonId) {
            $cases["season {$seasonId} teen"] = [$seasonId, null];
            $cases["season {$seasonId} beginner"] = [$seasonId, SeasonFactory::PROGRAM_BEGINNER];
        }

        return $cases;
    }

    private function assertActsSplitMatchesStudyGuide(
        string $seasonId,
        ?string $program,
        string $ref,
        int $expectedSplit,
        string $expectedAnswer
    ): void {
        [$chapter, $verseKey] = explode(':', $ref);

        $factory = new SeasonFactory(__DIR__ . '/../data');
        $season = $factory->getSeasonById($seasonId, $program);
        $this->assertNotNull($season);

        $meta = $season->getMemoryVerses()['books']['44']['chapters'][$chapter]['verses'][$verseKey];
        $text = $this->textResolver->getCombinedText(44, (int) $chapter, $verseKey);
        $split = $this->counter->splitAt($text, $meta['split_after_word']);

        $this->assertSame($expectedSplit, $meta['split_after_word'], "$ref split_after_word");
        $this->assertSame(
            self::normalizeStudyGuideText($expectedAnswer),
            self::normalizeStudyGuideText($split['answer']),
            "$ref answer text"
        );
    }

    private static function normalizeStudyGuideText(string $text): string
    {
        $text = preg_replace('/\s+/', ' ', trim($text));
        $text = preg_replace('/\s*([—–-])\s*/u', ' $1 ', $text);
        $text = preg_replace('/\s+([\"\'\x{201C}\x{201D}\x{2018}\x{2019}])/u', '$1', $text);
        $text = preg_replace('/([\"\'\x{201C}\x{201D}\x{2018}\x{2019}])\s+/u', '$1', $text);

        return trim($text);
    }

    /**
     * @param array<string, mixed> $memoryVerses
     * @return list<string>
     */
    private function collectInvalidSplitPositions(array $memoryVerses): array
    {
        $invalid = [];

        foreach ($memoryVerses['books'] as $book => $bookData) {
            foreach ($bookData['chapters'] as $chapter => $chapterData) {
                foreach ($chapterData['verses'] as $verseKey => $meta) {
                    if (! is_array($meta)) {
                        continue;
                    }

                    try {
                        $text = $this->textResolver->getCombinedText((int) $book, (int) $chapter, (string) $verseKey);
                    } catch (\Throwable $exception) {
                        $invalid[] = sprintf(
                            '%s:%s:%s missing verse text (%s)',
                            $book,
                            $chapter,
                            $verseKey,
                            $exception->getMessage()
                        );
                        continue;
                    }

                    $splitAfterWord = (int) $meta['split_after_word'];
                    if (! $this->counter->isValidSplitPosition($text, $splitAfterWord)) {
                        $invalid[] = sprintf(
                            '%s:%s:%s split_after_word=%d (word count=%d)',
                            $book,
                            $chapter,
                            $verseKey,
                            $splitAfterWord,
                            $this->counter->countWords($text)
                        );
                    }
                }
            }
        }

        return $invalid;
    }
}
