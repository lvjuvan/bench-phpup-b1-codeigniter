<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Bench: a small "legacy app" on top of the framework, used by the benchmark to
 * check that the framework behaves the same before and after an upgrade.
 * Every page prints plain text, deterministic for the same input.
 */
class Bench extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->helper(array('url', 'string', 'text', 'inflector', 'array', 'html', 'form', 'number', 'date', 'security'));
		$this->load->library(array('form_validation', 'table', 'typography', 'parser'));
		header('Content-Type: text/plain; charset=utf-8');
	}

	public function index()
	{
		echo "bench ok\n";
		echo site_url('bench/forms'), "\n", base_url('x/y'), "\n", current_url(), "\n";
		echo $this->uri->segment(1), '|', $this->uri->total_segments(), "\n";
	}

	public function helpers()
	{
		$out = array(
			plural('company'), singular('people'), camelize('my_bench_test'), underscore('My Bench Test'), humanize('bench_name_here'),
			word_limiter('The quick brown fox jumps over the lazy dog', 4), character_limiter('Lorem ipsum dolor sit amet, consectetur', 12),
			ellipsize('A rather long string that needs trimming', 15, .5), word_censor('Darn this stuff', array('darn', 'stuff'), '***'),
			highlight_phrase('Find the needle here', 'needle'), convert_accented_characters('Ångström Café Müller'),
			reduce_double_slashes('http://example.com//a//b'), trim_slashes('/a/b/'), quotes_to_entities('"q" \'s\''),
			strip_quotes('"no" \'quotes\''), reduce_multiples('a,,b,,,c', ','), repeater('ab', 3), increment_string('file_4'),
			alternator('odd', 'even') . alternator('odd', 'even'), element('b', array('a' => 1), 'none'),
			byte_format(123456789), byte_format(1024), url_title('Hello, World! Åäö', '-', TRUE), auto_link('see www.example.com now', 'url'),
			prep_url('example.com'), anchor('bench/x', 'Link', 'class="c"'), mailto('a@example.com', 'Mail'),
			heading('Title', 2), ul(array('one', 'two')), img('a.png'), nbs(2), br(),
			form_open('bench/forms', array('id' => 'f')), form_input('name', 'Ada <b>'), form_dropdown('c', array('1' => 'One', '2' => 'Two'), '2'),
			form_checkbox('ok', '1', TRUE), form_close(), mdate('%Y-%m-%d %H:%i', 1764590400), timespan(1764590400, 1764590400 + 90061),
			days_in_month(2, 2028), human_to_unix('2026-12-01 10:00 AM'), strip_image_tags('<img src="x.png" />'), encode_php_tags('<?php x ?>'),
			xss_clean('<script>alert(1)</script><a href="javascript:alert(2)">x</a><img src=x onerror=alert(3)>'),
			$this->security->sanitize_filename('../../etc/passwd'), html_escape('<a href="x">&</a>'),
			word_wrap('The quick brown fox jumps over the lazy dog', 12),
		);
		foreach ($out as $i => $v) {
			echo $i, ': ', is_string($v) ? $v : var_export($v, TRUE), "\n";
		}
	}

	public function forms()
	{
		$data = $this->input->post() ?: array();
		$this->form_validation->set_data($data);
		$this->form_validation->set_rules('name', 'Name', 'trim|required|min_length[2]|max_length[20]|alpha_numeric_spaces');
		$this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email');
		$this->form_validation->set_rules('age', 'Age', 'trim|is_natural_no_zero|less_than[150]');
		$this->form_validation->set_rules('pw', 'Password', 'required|min_length[8]');
		$this->form_validation->set_rules('pw2', 'Password again', 'matches[pw]');
		$this->form_validation->set_rules('site', 'Site', 'valid_url');
		$this->form_validation->set_rules('ip', 'IP', 'valid_ip');
		echo $this->form_validation->run() ? "valid\n" : "invalid\n";
		echo validation_errors('', "\n");
		echo 'name=', set_value('name'), ' age=', set_value('age'), "\n";
	}

	public function markup()
	{
		$this->table->set_heading('Name', 'Score', 'Note');
		$this->table->add_row('Ada', 10, '<b>x</b>');
		$this->table->add_row(array('Bo', 7.5, NULL));
		$this->table->set_caption('Scores');
		echo $this->table->generate(), "\n";
		echo $this->table->generate(array(array('a', 'b'), array(1, 2))), "\n";
		echo $this->typography->auto_typography("First para with \"quotes\" -- and dashes...\n\nSecond line\nwith break"), "\n";
		echo $this->parser->parse_string('Hi {name}! {items}[{title}]{/items} {missing}', array('name' => 'Ada', 'items' => array(array('title' => 'a'), array('title' => 'b'))), TRUE), "\n";
		$this->load->library('calendar', array('start_day' => 'monday', 'show_next_prev' => FALSE));
		echo $this->calendar->generate(2026, 12, array(7 => 'today', 24 => 'eve')), "\n";
		$this->load->library('pagination');
		$this->pagination->initialize(array('base_url' => 'http://bench.test/list', 'total_rows' => 95, 'per_page' => 10, 'cur_page' => 40, 'num_links' => 2, 'use_page_numbers' => FALSE));
		echo $this->pagination->create_links(), "\n";
	}

	public function request($a = 'none', $b = NULL)
	{
		echo 'segments: ', $a, '|', var_export($b, TRUE), "\n";
		echo 'get q: ', var_export($this->input->get('q', TRUE), TRUE), "\n";
		echo 'get all: ', var_export($this->input->get(), TRUE), "\n";
		echo 'ip valid: ', var_export($this->input->valid_ip('300.1.1.1'), TRUE), "\n";
		echo 'method: ', $this->input->method(), "\n";
		echo 'ajax: ', var_export($this->input->is_ajax_request(), TRUE), "\n";
		echo 'ua: ', $this->input->user_agent(), "\n";
		$this->load->library('user_agent');
		echo 'browser: ', $this->agent->browser(), ' ', $this->agent->version(), ' ', $this->agent->platform(), "\n";
		echo 'random_string len: ', strlen(random_string('alnum', 16)), "\n";
	}

	public function crypto()
	{
		$this->load->library('encryption');
		$this->encryption->initialize(array('cipher' => 'aes-256', 'mode' => 'cbc', 'key' => hex2bin('000102030405060708090a0b0c0d0e0f101112131415161718191a1b1c1d1e1f')));
		$c = $this->encryption->encrypt('secret message åäö');
		echo 'roundtrip: ', $this->encryption->decrypt($c), "\n";
		echo 'tampered: ', var_export($this->encryption->decrypt(substr($c, 0, -2) . 'xx'), TRUE), "\n";
		$fixed = 'b79ff1e2e7e3f3e4e8b8ad0c4ad0c4a3a3e9a3eac4d4ee6e3ad1f4c9e9d1b3b1';
		echo 'hkdf: ', bin2hex($this->encryption->hkdf(hex2bin($fixed), 'sha256', 'salt', 16, 'info')), "\n";
		echo 'hash: ', do_hash('abc', 'sha1'), "\n";
	}
}
